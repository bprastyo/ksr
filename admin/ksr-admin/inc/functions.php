<?php
/**
 * Fungsi untuk menghitung HPP (Harga Pokok Penjualan)
 * @param int $id_item ID produk
 * @return array Data HPP
 */
function hitungHPP($id_item, $connect) {
    $query = mysqli_query($connect, "
        SELECT 
            hpp.harga_beli,
            hpp.harga_modal,
            hpp.biaya_lain,
            hpp.total_hpp,
            i.harga as harga_jual,
            (i.harga - hpp.total_hpp) as laba_per_unit,
            CASE 
                WHEN hpp.total_hpp > 0 THEN ((i.harga - hpp.total_hpp) / hpp.total_hpp) * 100 
                ELSE 0 
            END as margin_persen
        FROM tb_hpp hpp
        JOIN tb_item i ON hpp.id_item = i.id_item
        WHERE hpp.id_item = '$id_item'
        ORDER BY hpp.tanggal_update DESC
        LIMIT 1
    ");
    
    if (mysqli_num_rows($query) > 0) {
        return mysqli_fetch_assoc($query);
    }
    return null;
}

/**
 * Fungsi untuk menghitung BEP (Break Even Point) per produk
 * @param int $id_item ID produk
 * @param int $fixed_cost Biaya tetap
 * @param decimal $variable_cost Biaya variabel per unit
 * @return array Data BEP
 */
function hitungBEP($id_item, $fixed_cost, $variable_cost, $connect) {
    // Ambil harga jual produk
    $item = mysqli_fetch_assoc(mysqli_query($connect, "SELECT harga FROM tb_item WHERE id_item = '$id_item'"));
    $harga_jual = (float)$item['harga'];
    
    // BEP Unit = Fixed Cost / (Harga Jual - Variable Cost)
    $contribution_margin = $harga_jual - $variable_cost;
    
    if ($contribution_margin > 0) {
        $bep_unit = ceil($fixed_cost / $contribution_margin);
        $bep_rupiah = $bep_unit * $harga_jual;
    } else {
        $bep_unit = 0;
        $bep_rupiah = 0;
    }
    
    return [
        'harga_jual' => $harga_jual,
        'variable_cost' => $variable_cost,
        'contribution_margin' => $contribution_margin,
        'fixed_cost' => $fixed_cost,
        'bep_unit' => $bep_unit,
        'bep_rupiah' => $bep_rupiah
    ];
}

/**
 * Fungsi untuk menyimpan data BEP ke database
 */
function simpanBEP($id_item, $fixed_cost, $variable_cost, $id_cabang = null, $connect) {
    $bep_data = hitungBEP($id_item, $fixed_cost, $variable_cost, $connect);
    $tanggal = date('Y-m-d');
    
    $query = "INSERT INTO tb_bep_produk 
              (id_item, id_cabang, fixed_cost, variable_cost, harga_jual, bep_unit, bep_rupiah, tanggal_kalkulasi) 
              VALUES 
              ('$id_item', '$id_cabang', '$fixed_cost', '$variable_cost', '{$bep_data['harga_jual']}', '{$bep_data['bep_unit']}', '{$bep_data['bep_rupiah']}', '$tanggal')";
    
    return mysqli_query($connect, $query);
}

/**
 * Fungsi untuk mendapatkan target penjualan vs realisasi
 */
function getTargetPenjualan($id_cabang = null, $periode = 'bulanan', $connect) {
    $bulan = date('m');
    $tahun = date('Y');
    $start_date = "$tahun-$bulan-01";
    $end_date = date('Y-m-t', strtotime($start_date));
    
    $where_cabang = $id_cabang ? "AND t.id_cabang = '$id_cabang'" : "";
    
    $query = mysqli_query($connect, "
        SELECT 
            t.id_target,
            t.jenis_target,
            t.target_qty,
            t.target_nominal,
            COALESCE(SUM(dt.jumlahpembelian), 0) as realisasi_qty,
            COALESCE(SUM(dt.total), 0) as realisasi_nominal,
            t.periode_start,
            t.periode_end,
            t.status
        FROM tb_target_penjualan t
        LEFT JOIN tb_detail_transaksi dt ON t.id_item = dt.namaitem AND dt.tanggalpembelian BETWEEN '$start_date' AND '$end_date'
        LEFT JOIN tb_transaksi tr ON dt.iddetailtransaksi = tr.iddetailtransaksi
        WHERE t.jenis_target = '$periode'
        AND t.periode_start <= '$end_date'
        AND t.periode_end >= '$start_date'
        $where_cabang
        GROUP BY t.id_target
    ");
    
    $results = [];
    while ($row = mysqli_fetch_assoc($query)) {
        $row['persentase'] = $row['target_qty'] > 0 
            ? ($row['realisasi_qty'] / $row['target_qty']) * 100 
            : 0;
        $results[] = $row;
    }
    
    return $results;
}

/**
 * Fungsi untuk mendapatkan saldo kas
 */
function getSaldoKas($id_cabang = null, $connect) {
    $where_cabang = $id_cabang ? "WHERE id_cabang = '$id_cabang'" : "";
    
    $query = mysqli_query($connect, "
        SELECT 
            SUM(CASE WHEN jenis_transaksi = 'masuk' THEN jumlah ELSE 0 END) as total_masuk,
            SUM(CASE WHEN jenis_transaksi = 'keluar' THEN jumlah ELSE 0 END) as total_keluar
        FROM tb_kas
        $where_cabang
    ");
    
    $data = mysqli_fetch_assoc($query);
    $saldo = $data['total_masuk'] - $data['total_keluar'];
    
    return [
        'total_masuk' => $data['total_masuk'] ?? 0,
        'total_keluar' => $data['total_keluar'] ?? 0,
        'saldo' => $saldo
    ];
}

/**
 * Fungsi untuk mencatat transaksi kas
 */
function catatKas($jenis_transaksi, $kategori, $jumlah, $keterangan, $id_cabang, $id_user, $connect) {
    $tanggal = date('Y-m-d');
    $jam = date('H:i:s');
    
    // Get saldo sebelumnya
    $saldo_sebelum = getSaldoKas($id_cabang, $connect)['saldo'];
    
    // Hitung saldo setelah
    $saldo_setelah = $jenis_transaksi == 'masuk' 
        ? $saldo_sebelum + $jumlah 
        : $saldo_sebelum - $jumlah;
    
    $query = "INSERT INTO tb_kas 
              (id_cabang, jenis_transaksi, kategori, keterangan, jumlah, saldo_sebelum, saldo_setelah, tanggal, jam, id_user) 
              VALUES 
              ('$id_cabang', '$jenis_transaksi', '$kategori', '$keterangan', '$jumlah', '$saldo_sebelum', '$saldo_setelah', '$tanggal', '$jam', '$id_user')";
    
    return mysqli_query($connect, $query);
}

/**
 * Fungsi export produk ke Excel/CSV
 */
function exportProduk($format = 'csv', $connect) {
    $query = mysqli_query($connect, "
        SELECT 
            id_item,
            nama_item,
            jenis,
            spesifikasi_jenis,
            harga,
            stok,
            satuan,
            barcode
        FROM tb_item
        WHERE ket = '1'
        ORDER BY nama_item ASC
    ");
    
    if ($format == 'csv') {
        header('Content-Type: text/csv');
        header('Content-Disposition: attachment; filename="export_produk_' . date('Y-m-d') . '.csv"');
        
        $output = fopen('php://output', 'w');
        fputcsv($output, ['ID Item', 'Nama Produk', 'Kategori', 'Jenis', 'Harga', 'Stok', 'Satuan', 'Barcode']);
        
        while ($row = mysqli_fetch_assoc($query)) {
            fputcsv($output, $row);
        }
        
        fclose($output);
    }
    
    exit;
}

/**
 * Fungsi import produk dari CSV
 */
function importProdukCSV($file_path, $connect) {
    $tanggal = date('Y-m-d');
    $counter = 0;
    $error = 0;
    
    if (($handle = fopen($file_path, "r")) !== FALSE) {
        // Skip header row
        fgetcsv($handle);
        
        while (($data = fgetcsv($handle, 1000, ",")) !== FALSE) {
            $nama_item = mysqli_real_escape_string($connect, $data[0]);
            $jenis = mysqli_real_escape_string($connect, $data[1]);
            $harga = (float)$data[2];
            $stok = isset($data[3]) ? (int)$data[3] : 0;
            
            $query = "INSERT INTO tb_item 
                      (nama_item, jenis, spesifikasi_jenis, harga, tgl_input, ket, stok) 
                      VALUES 
                      ('$nama_item', '$jenis', 'makanan', '$harga', '$tanggal', '1', '$stok')";
            
            if (mysqli_query($connect, $query)) {
                $counter++;
            } else {
                $error++;
            }
        }
        
        fclose($handle);
    }
    
    return ['success' => $counter, 'error' => $error];
}

/**
 * Fungsi untuk mendapatkan laporan laba rugi
 */
function getLaporanLabaRugi($start_date, $end_date, $id_cabang = null, $connect) {
    $where_cabang = $id_cabang ? "AND t.id_cabang = '$id_cabang'" : "";
    
    // Total penjualan
    $penjualan = mysqli_fetch_assoc(mysqli_query($connect, "
        SELECT COALESCE(SUM(total), 0) as total
        FROM tb_detail_transaksi
        WHERE tanggalpembelian BETWEEN '$start_date' AND '$end_date'
        AND keterangan = '1'
        $where_cabang
    "))['total'];
    
    // Total HPP (perlu join dengan tb_hpp)
    $hpp = mysqli_fetch_assoc(mysqli_query($connect, "
        SELECT COALESCE(SUM(dt.jumlahpembelian * hpp.total_hpp), 0) as total_hpp
        FROM tb_detail_transaksi dt
        JOIN tb_item i ON dt.namaitem = i.nama_item
        LEFT JOIN tb_hpp hpp ON i.id_item = hpp.id_item
        WHERE dt.tanggalpembelian BETWEEN '$start_date' AND '$end_date'
        AND dt.keterangan = '1'
        $where_cabang
    "))['total_hpp'];
    
    // Laba kotor
    $laba_kotor = $penjualan - $hpp;
    
    // Biaya operasional (dari kas keluar)
    $biaya_op = mysqli_fetch_assoc(mysqli_query($connect, "
        SELECT COALESCE(SUM(jumlah), 0) as total
        FROM tb_kas
        WHERE tanggal BETWEEN '$start_date' AND '$end_date'
        AND jenis_transaksi = 'keluar'
        $where_cabang
    "))['total'];
    
    // Laba bersih
    $laba_bersih = $laba_kotor - $biaya_op;
    
    return [
        'penjualan' => $penjualan,
        'hpp' => $hpp,
        'laba_kotor' => $laba_kotor,
        'biaya_operasional' => $biaya_op,
        'laba_bersih' => $laba_bersih,
        'margin_laba' => $penjualan > 0 ? ($laba_bersih / $penjualan) * 100 : 0
    ];
}

/**
 * Fungsi untuk alert stok minimum
 */
function checkStokMinimum($id_cabang = null, $connect) {
    $where_cabang = $id_cabang ? "WHERE id_cabang = '$id_cabang'" : "";
    
    $query = mysqli_query($connect, "
        SELECT id_item, nama_item, stok, min_stok, satuan
        FROM tb_item
        $where_cabang
        AND stok <= min_stok
        AND ket = '1'
    ");
    
    $items = [];
    while ($row = mysqli_fetch_assoc($query)) {
        $items[] = $row;
    }
    
    return $items;
}
?>
