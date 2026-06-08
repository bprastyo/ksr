<?php
include '../dist/koneksi.php';
include '../inc/functions.php';

// Export to CSV
if (isset($_GET['export'])) {
    exportProduk('csv', $connect);
}

// Import from CSV
if (isset($_POST['import'])) {
    if (isset($_FILES['file_csv']) && $_FILES['file_csv']['error'] == 0) {
        $allowed = array('csv', 'txt');
        $filename = $_FILES['file_csv']['name'];
        $ext = pathinfo($filename, PATHINFO_EXTENSION);
        
        if (in_array(strtolower($ext), $allowed)) {
            $upload_path = 'uploads/' . basename($filename);
            
            // Create uploads directory if not exists
            if (!file_exists('uploads')) {
                mkdir('uploads', 0777, true);
            }
            
            if (move_uploaded_file($_FILES['file_csv']['tmp_name'], $upload_path)) {
                $result = importProdukCSV($upload_path, $connect);
                $success = "Import berhasil! " . $result['success'] . " data masuk, " . $result['error'] . " gagal.";
            } else {
                $error = "Gagal mengupload file";
            }
        } else {
            $error = "Format file tidak didukung. Gunakan CSV.";
        }
    } else {
        $error = "Silakan pilih file untuk diimport";
    }
}

// Get all products
$products = mysqli_query($connect, "
    SELECT i.*, j.nama_jenis as kategori, c.nama_cabang
    FROM tb_item i
    LEFT JOIN tb_jenis j ON i.jenis = j.id_jenis
    LEFT JOIN tb_cabang c ON i.id_cabang = c.id_cabang
    WHERE i.ket = '1'
    ORDER BY i.nama_item ASC
");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Export Import Produk - KSR Admin</title>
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
                        <i class="fa fa-upload"></i> Export & Import Produk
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
                <!-- Export Section -->
                <div class="col-lg-6">
                    <div class="panel panel-default">
                        <div class="panel-heading">
                            <i class="fa fa-download"></i> Export Produk
                        </div>
                        <div class="panel-body">
                            <div class="alert alert-info">
                                <strong>Format Export:</strong> CSV (Comma Separated Values)<br>
                                File akan berisi: ID Item, Nama Produk, Kategori, Jenis, Harga, Stok, Satuan, Barcode
                            </div>
                            
                            <form method="GET">
                                <input type="hidden" name="hal" value="page/export_produk.php">
                                <button type="submit" name="export" class="btn btn-warning btn-lg">
                                    <i class="fa fa-file-excel"></i> Export ke CSV
                                </button>
                            </form>
                            
                            <hr>
                            
                            <h4>Template Format CSV</h4>
                            <p>Untuk import, gunakan format CSV berikut:</p>
                            <pre style="background: #f5f5f5; padding: 15px; border-radius: 5px;">
Nama Produk,Kategori,Harga,Stok
Kopi Susu,kopisusu,15000,100
Nasi Goreng,kbh,25000,50
                            </pre>
                            <a href="data:application/csv,Nama%20Produk%2CKategori%2CHarga%2CStok%0AContoh%20Produk%2Ckategori%2C10000%2C50" 
                               download="template_produk.csv" 
                               class="btn btn-info btn-sm">
                                <i class="fa fa-download"></i> Download Template
                            </a>
                        </div>
                    </div>
                </div>
                
                <!-- Import Section -->
                <div class="col-lg-6">
                    <div class="panel panel-default">
                        <div class="panel-heading">
                            <i class="fa fa-upload"></i> Import Produk
                        </div>
                        <div class="panel-body">
                            <div class="alert alert-warning">
                                <strong>Penting:</strong><br>
                                - Pastikan format file CSV sesuai template<br>
                                - Data yang sudah ada tidak akan ditimpa<br>
                                - Hanya produk dengan status aktif yang akan ditampilkan
                            </div>
                            
                            <form method="POST" enctype="multipart/form-data">
                                <div class="form-group">
                                    <label>Pilih File CSV</label>
                                    <input type="file" name="file_csv" class="form-control" accept=".csv,.txt" required>
                                </div>
                                
                                <div class="checkbox">
                                    <label>
                                        <input type="checkbox" name="drop" value="1"> 
                                        <strong>Hapus semua data produk sebelum import</strong>
                                        <span class="text-danger">(PERINGATAN: Tidak dapat dibatalkan!)</span>
                                    </label>
                                </div>
                                
                                <button type="submit" name="import" class="btn btn-primary btn-lg">
                                    <i class="fa fa-upload"></i> Import Produk
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Product List -->
            <div class="row mt-20">
                <div class="col-lg-12">
                    <div class="panel panel-default">
                        <div class="panel-heading">
                            <i class="fa fa-list"></i> Daftar Produk (<?= mysqli_num_rows($products); ?> items)
                        </div>
                        <div class="panel-body">
                            <div class="table-responsive">
                                <table class="table table-striped table-bordered" id="productTable">
                                    <thead>
                                        <tr>
                                            <th>ID</th>
                                            <th>Nama Produk</th>
                                            <th>Kategori</th>
                                            <th>Jenis</th>
                                            <th>Harga</th>
                                            <th>Stok</th>
                                            <th>Satuan</th>
                                            <th>Cabang</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php while ($product = mysqli_fetch_assoc($products)): ?>
                                        <tr>
                                            <td><?= $product['id_item']; ?></td>
                                            <td><?= $product['nama_item']; ?></td>
                                            <td><?= $product['kategori'] ?? '-'; ?></td>
                                            <td><?= $product['spesifikasi_jenis']; ?></td>
                                            <td align="right"><?= rupiah($product['harga']); ?></td>
                                            <td align="center"><?= $product['stok'] ?? 0; ?></td>
                                            <td><?= $product['satuan'] ?? 'pcs'; ?></td>
                                            <td><?= $product['nama_cabang'] ?? 'Pusat'; ?></td>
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
    <script src="../vendor/datatables/js/jquery.dataTables.min.js"></script>
    <script src="../vendor/datatables-plugins/dataTables.bootstrap.min.js"></script>
    <script>
    $(document).ready(function() {
        $('#productTable').DataTable({
            responsive: true,
            pageLength: 10,
            language: {
                search: "Cari:",
                paginate: {
                    first: "Pertama",
                    last: "Terakhir",
                    next: "Berikutnya",
                    previous: "Sebelumnya"
                }
            }
        });
    });
    </script>
</body>
</html>
