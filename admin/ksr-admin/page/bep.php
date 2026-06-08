<?php
include '../dist/koneksi.php';
include '../inc/functions.php';

// Handle form submit untuk BEP
if (isset($_POST['hitung_bep'])) {
    $id_item = $_POST['id_item'];
    $fixed_cost = $_POST['fixed_cost']; // Biaya tetap (sewa, gaji, dll)
    $variable_cost = $_POST['variable_cost']; // Biaya variabel per unit
    $id_cabang = $_POST['id_cabang'];
    
    // Hitung dan simpan BEP
    if (simpanBEP($id_item, $fixed_cost, $variable_cost, $id_cabang, $connect)) {
        $success = "BEP berhasil dihitung dan disimpan!";
    } else {
        $error = "Gagal menghitung BEP";
    }
}

// Get items with HPP
$items_hpp = mysqli_query($connect, "
    SELECT i.*, h.total_hpp 
    FROM tb_item i
    JOIN tb_hpp h ON i.id_item = h.id_item
    WHERE i.ket = '1'
    ORDER BY i.nama_item ASC
");

// Get existing BEP data
$bep_data = mysqli_query($connect, "
    SELECT b.*, i.nama_item, i.harga
    FROM tb_bep_produk b
    JOIN tb_item i ON b.id_item = i.id_item
    ORDER BY b.tanggal_kalkulasi DESC
");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kalkulator BEP - KSR Admin</title>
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
                        <i class="fa fa-chart-line"></i> Kalkulator BEP (Break Even Point)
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
                <div class="col-lg-5">
                    <div class="panel panel-default">
                        <div class="panel-heading">
                            <i class="fa fa-calculator"></i> Hitung BEP Per Produk
                        </div>
                        <div class="panel-body">
                            <form method="POST">
                                <div class="form-group">
                                    <label>Pilih Produk</label>
                                    <select name="id_item" class="form-control" required>
                                        <option value="">-- Pilih Produk --</option>
                                        <?php while ($item = mysqli_fetch_assoc($items_hpp)): ?>
                                        <option value="<?= $item['id_item']; ?>" data-hpp="<?= $item['total_hpp']; ?>">
                                            <?= $item['nama_item']; ?> (HPP: <?= rupiah($item['total_hpp']); ?>)
                                        </option>
                                        <?php endwhile; ?>
                                    </select>
                                </div>
                                
                                <div class="form-group">
                                    <label>Cabang</label>
                                    <select name="id_cabang" class="form-control">
                                        <option value="1">Cabang Pusat</option>
                                    </select>
                                </div>
                                
                                <div class="form-group">
                                    <label>Biaya Tetap (Fixed Cost) per Bulan</label>
                                    <small class="text-muted">Sewa tempat, gaji karyawan, listrik, dll</small>
                                    <input type="number" name="fixed_cost" class="form-control" placeholder="0" step="0.01" required>
                                </div>
                                
                                <div class="form-group">
                                    <label>Biaya Variabel per Unit</label>
                                    <small class="text-muted">Bahan baku, kemasan, dll per produk</small>
                                    <input type="number" name="variable_cost" class="form-control" placeholder="0" step="0.01" required>
                                </div>
                                
                                <button type="submit" name="hitung_bep" class="btn btn-info">
                                    <i class="fa fa-calculator"></i> Hitung BEP
                                </button>
                            </form>
                            
                            <hr>
                            
                            <div class="alert alert-info">
                                <strong>Rumus BEP:</strong><br>
                                BEP (Unit) = Fixed Cost / (Harga Jual - Variable Cost)<br><br>
                                BEP (Rupiah) = BEP Unit × Harga Jual
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-7">
                    <div class="panel panel-default">
                        <div class="panel-heading">
                            <i class="fa fa-table"></i> Hasil Perhitungan BEP
                        </div>
                        <div class="panel-body">
                            <div class="table-responsive">
                                <table class="table table-striped">
                                    <thead>
                                        <tr>
                                            <th>Produk</th>
                                            <th>Harga Jual</th>
                                            <th>Fixed Cost</th>
                                            <th>Variable Cost</th>
                                            <th>BEP Unit</th>
                                            <th>BEP Rupiah</th>
                                            <th>Tanggal</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php while ($bep = mysqli_fetch_assoc($bep_data)): ?>
                                        <tr>
                                            <td><?= $bep['nama_item']; ?></td>
                                            <td><?= rupiah($bep['harga']); ?></td>
                                            <td><?= rupiah($bep['fixed_cost']); ?></td>
                                            <td><?= rupiah($bep['variable_cost']); ?></td>
                                            <td><strong><?= number_format($bep['bep_unit'], 0, ',', '.'); ?></strong></td>
                                            <td><strong><?= rupiah($bep['bep_rupiah']); ?></strong></td>
                                            <td><?= tanggal_indo($bep['tanggal_kalkulasi']); ?></td>
                                        </tr>
                                        <?php endwhile; ?>
                                        
                                        <?php if (mysqli_num_rows($bep_data) == 0): ?>
                                        <tr>
                                            <td colspan="7" class="text-center">Belum ada data BEP</td>
                                        </tr>
                                        <?php endif; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Target Penjualan untuk mencapai BEP -->
            <div class="row mt-20">
                <div class="col-lg-12">
                    <div class="panel panel-default">
                        <div class="panel-heading">
                            <i class="fa fa-bullseye"></i> Target Penjualan untuk Mencapai BEP
                        </div>
                        <div class="panel-body">
                            <p>Untuk mencapai Break Even Point (tidak rugi), Anda harus menjual produk minimal sesuai nilai BEP Unit yang telah dihitung.</p>
                            
                            <div class="row">
                                <?php
                                mysqli_data_seek($bep_data, 0);
                                while ($bep = mysqli_fetch_assoc($bep_data)):
                                    $target_per_hari = ceil($bep['bep_unit'] / 30);
                                ?>
                                <div class="col-md-4">
                                    <div class="stats-card warning">
                                        <div class="label"><?= $bep['nama_item']; ?></div>
                                        <div class="value"><?= $bep['bep_unit']; ?> unit/bulan</div>
                                        <small>atau <?= $target_per_hari; ?> unit/hari</small>
                                    </div>
                                </div>
                                <?php endwhile; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <script src="../vendor/jquery/jquery.min.js"></script>
    <script src="../vendor/bootstrap/js/bootstrap.min.js"></script>
    <script>
    $(document).ready(function() {
        $('select[name="id_item"]').change(function() {
            var hpp = $(this).find('option:selected').data('hpp');
            if (hpp) {
                $('input[name="variable_cost"]').val(hpp);
            }
        });
    });
    </script>
</body>
</html>
