<?php
include '../dist/koneksi.php';
include '../inc/functions.php';

// Handle form submit
if (isset($_POST['simpan'])) {
    $id_item = $_POST['id_item'];
    $harga_beli = $_POST['harga_beli'];
    $harga_modal = $_POST['harga_modal'];
    $biaya_lain = $_POST['biaya_lain'];
    $total_hpp = $harga_beli + $harga_modal + $biaya_lain;
    $margin = $_POST['margin_keuntungan'];
    $tanggal = date('Y-m-d');
    $id_cabang = $_POST['id_cabang'];
    
    // Cek apakah sudah ada data HPP untuk item ini
    $check = mysqli_query($connect, "SELECT * FROM tb_hpp WHERE id_item = '$id_item'");
    
    if (mysqli_num_rows($check) > 0) {
        // Update
        $query = "UPDATE tb_hpp SET 
                  harga_beli = '$harga_beli',
                  harga_modal = '$harga_modal',
                  biaya_lain = '$biaya_lain',
                  total_hpp = '$total_hpp',
                  margin_keuntungan = '$margin',
                  tanggal_update = '$tanggal',
                  id_cabang = '$id_cabang'
                  WHERE id_item = '$id_item'";
    } else {
        // Insert
        $query = "INSERT INTO tb_hpp 
                  (id_item, harga_beli, harga_modal, biaya_lain, total_hpp, margin_keuntungan, tanggal_update, id_cabang) 
                  VALUES 
                  ('$id_item', '$harga_beli', '$harga_modal', '$biaya_lain', '$total_hpp', '$margin', '$tanggal', '$id_cabang')";
    }
    
    if (mysqli_query($connect, $query)) {
        $success = "Data HPP berhasil disimpan!";
    } else {
        $error = "Gagal menyimpan data HPP: " . mysqli_error($connect);
    }
}

// Get all items
$items = mysqli_query($connect, "SELECT * FROM tb_item WHERE ket = '1' ORDER BY nama_item ASC");

// Get all cabang
$cabangs = mysqli_query($connect, "SELECT * FROM tb_cabang WHERE status = '1'");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola HPP - KSR Admin</title>
    <link href="../vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <link href="../vendor/font-awesome/css/font-awesome.min.css" rel="stylesheet">
    <link href="../dist/css/modern-style.css" rel="stylesheet">
</head>
<body>
    <div id="wrapper">
        <?php include "navbar.php"; ?>
        
        <div id="page-wrapper">
            <div class="row">
                <div class="col-lg-12">
                    <h1 class="page-header">
                        <i class="fa fa-calculator"></i> Kelola HPP (Harga Pokok Penjualan)
                    </h1>
                </div>
            </div>
            
            <?php if (isset($success)): ?>
            <div class="alert alert-success"><?= $success; ?></div>
            <?php endif; ?>
            
            <?php if (isset($error)): ?>
            <div class="alert alert-danger"><?= $error; ?></div>
            <?php endif; ?>
            
            <div class="row">
                <div class="col-lg-6">
                    <div class="panel panel-default">
                        <div class="panel-heading">
                            <i class="fa fa-plus"></i> Tambah/Edit HPP
                        </div>
                        <div class="panel-body">
                            <form method="POST">
                                <div class="form-group">
                                    <label>Pilih Produk</label>
                                    <select name="id_item" class="form-control" required>
                                        <option value="">-- Pilih Produk --</option>
                                        <?php while ($item = mysqli_fetch_assoc($items)): ?>
                                        <option value="<?= $item['id_item']; ?>"><?= $item['nama_item']; ?> (<?= rupiah($item['harga']); ?>)</option>
                                        <?php endwhile; ?>
                                    </select>
                                </div>
                                
                                <div class="form-group">
                                    <label>Cabang</label>
                                    <select name="id_cabang" class="form-control">
                                        <option value="1">Cabang Pusat</option>
                                        <?php while ($cabang = mysqli_fetch_assoc($cabangs)): ?>
                                        <option value="<?= $cabang['id_cabang']; ?>"><?= $cabang['nama_cabang']; ?></option>
                                        <?php endwhile; ?>
                                    </select>
                                </div>
                                
                                <div class="form-group">
                                    <label>Harga Beli Bahan</label>
                                    <input type="number" name="harga_beli" class="form-control" placeholder="0" step="0.01" required>
                                </div>
                                
                                <div class="form-group">
                                    <label>Harga Modal Lainnya</label>
                                    <input type="number" name="harga_modal" class="form-control" placeholder="0" step="0.01">
                                </div>
                                
                                <div class="form-group">
                                    <label>Biaya Lain-lain (Transport, dll)</label>
                                    <input type="number" name="biaya_lain" class="form-control" placeholder="0" step="0.01">
                                </div>
                                
                                <div class="form-group">
                                    <label>Margin Keuntungan (%)</label>
                                    <input type="number" name="margin_keuntungan" class="form-control" placeholder="0" step="0.01">
                                </div>
                                
                                <button type="submit" name="simpan" class="btn btn-primary">
                                    <i class="fa fa-save"></i> Simpan HPP
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-6">
                    <div class="panel panel-default">
                        <div class="panel-heading">
                            <i class="fa fa-info-circle"></i> Informasi HPP
                        </div>
                        <div class="panel-body">
                            <div class="alert alert-info">
                                <strong>Rumus HPP:</strong><br>
                                Total HPP = Harga Beli + Harga Modal + Biaya Lain<br><br>
                                <strong>Margin Keuntungan:</strong><br>
                                Margin digunakan untuk menghitung persentase keuntungan dari produk.
                            </div>
                            
                            <h4>Daftar HPP Produk</h4>
                            <div class="table-responsive">
                                <table class="table table-striped">
                                    <thead>
                                        <tr>
                                            <th>Produk</th>
                                            <th>Total HPP</th>
                                            <th>Harga Jual</th>
                                            <th>Laba</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        $hpp_data = mysqli_query($connect, "
                                            SELECT 
                                                i.nama_item,
                                                i.harga,
                                                h.total_hpp,
                                                (i.harga - h.total_hpp) as laba
                                            FROM tb_hpp h
                                            JOIN tb_item i ON h.id_item = i.id_item
                                            ORDER BY i.nama_item ASC
                                        ");
                                        while ($row = mysqli_fetch_assoc($hpp_data)):
                                        ?>
                                        <tr>
                                            <td><?= $row['nama_item']; ?></td>
                                            <td><?= rupiah($row['total_hpp']); ?></td>
                                            <td><?= rupiah($row['harga']); ?></td>
                                            <td><?= rupiah($row['laba']); ?></td>
                                        </tr>
                                        <?php endwhile; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <script src="../vendor/jquery/jquery.min.js"></script>
    <script src="../vendor/bootstrap/js/bootstrap.min.js"></script>
</body>
</html>
