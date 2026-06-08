<?php
include '../dist/koneksi.php';
include '../inc/functions.php';

$tanggal = date('Y-m-d');
$id_cabang = isset($_GET['cabang']) ? $_GET['cabang'] : 1; // Default cabang 1

// Get data dashboard
$lap_harian = mysqli_query($connect, "
    SELECT 
        SUM(jumlahpembelian) as qty,
        SUM(total) as total_penjualan,
        SUM(diskon) as total_diskon
    FROM tb_detail_transaksi 
    WHERE tanggalpembelian='$tanggal' 
    AND keterangan='1'
");
$tampil_countall = mysqli_fetch_assoc($lap_harian);

// Get total transaksi hari ini
$total_transaksi = mysqli_fetch_assoc(mysqli_query($connect, "
    SELECT COUNT(*) as count 
    FROM tb_transaksi 
    WHERE tgl_pembelian='$tanggal' 
    AND ket='1'
"))['count'];

// Get saldo kas
$saldo_kas = getSaldoKas($id_cabang, $connect);

// Get produk dengan stok minimum
$stok_minimum = checkStokMinimum($id_cabang, $connect);

// Get target penjualan
$target = getTargetPenjualan($id_cabang, 'bulanan', $connect);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - KSR Admin</title>
    <link href="../vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <link href="../vendor/font-awesome/css/font-awesome.min.css" rel="stylesheet">
    <link href="../dist/css/modern-style.css" rel="stylesheet">
</head>
<body>
    <div id="wrapper">
        <!-- Sidebar -->
        <?php include "navbar.php"; ?>
        
        <!-- Page Content -->
        <div id="page-wrapper">
            <div class="row">
                <div class="col-lg-12">
                    <h1 class="page-header">
                        <i class="fa fa-dashboard"></i> Dashboard
                        <small><?= tanggal_indo($tanggal); ?></small>
                    </h1>
                </div>
            </div>
            
            <!-- Stats Cards -->
            <div class="row">
                <div class="col-lg-3 col-md-6">
                    <div class="stats-card success">
                        <div class="icon"><i class="fa fa-shopping-cart"></i></div>
                        <div class="label">Total Transaksi</div>
                        <div class="value"><?= $total_transaksi; ?></div>
                    </div>
                </div>
                
                <div class="col-lg-3 col-md-6">
                    <div class="stats-card info">
                        <div class="icon"><i class="fa fa-money"></i></div>
                        <div class="label">Penjualan Hari Ini</div>
                        <div class="value"><?= rupiah($tampil_countall['total_penjualan'] ?? 0); ?></div>
                    </div>
                </div>
                
                <div class="col-lg-3 col-md-6">
                    <div class="stats-card warning">
                        <div class="icon"><i class="fa fa-cube"></i></div>
                        <div class="label">Qty Terjual</div>
                        <div class="value"><?= number_format($tampil_countall['qty'] ?? 0, 0, ',', '.'); ?></div>
                    </div>
                </div>
                
                <div class="col-lg-3 col-md-6">
                    <div class="stats-card primary">
                        <div class="icon"><i class="fa fa-wallet"></i></div>
                        <div class="label">Saldo Kas</div>
                        <div class="value"><?= rupiah($saldo_kas['saldo']); ?></div>
                    </div>
                </div>
            </div>
            
            <!-- Alert Stok Minimum -->
            <?php if (count($stok_minimum) > 0): ?>
            <div class="row mt-20">
                <div class="col-lg-12">
                    <div class="alert alert-warning">
                        <strong><i class="fa fa-exclamation-triangle"></i> Peringatan Stok Minimum!</strong>
                        <ul style="margin-top: 10px;">
                            <?php foreach ($stok_minimum as $item): ?>
                            <li><?= $item['nama_item']; ?> - Stok: <?= $item['stok']; ?> <?= $item['satuan']; ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                </div>
            </div>
            <?php endif; ?>
            
            <!-- Target Penjualan -->
            <div class="row mt-20">
                <div class="col-lg-12">
                    <div class="panel panel-default">
                        <div class="panel-heading">
                            <i class="fa fa-bullseye"></i> Target Penjualan Bulan Ini
                        </div>
                        <div class="panel-body">
                            <div class="table-responsive">
                                <table class="table table-striped">
                                    <thead>
                                        <tr>
                                            <th>Target</th>
                                            <th>Qty Target</th>
                                            <th>Realisasi</th>
                                            <th>Persentase</th>
                                            <th>Status</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($target as $t): ?>
                                        <tr>
                                            <td><?= $t['jenis_target']; ?></td>
                                            <td><?= $t['target_qty']; ?></td>
                                            <td><?= $t['realisasi_qty']; ?></td>
                                            <td>
                                                <div class="progress" style="margin-bottom: 0;">
                                                    <div class="progress-bar progress-bar-success" 
                                                         style="width: <?= min($t['persentase'], 100); ?>%">
                                                        <?= number_format($t['persentase'], 1); ?>%
                                                    </div>
                                                </div>
                                            </td>
                                            <td>
                                                <?php if ($t['persentase'] >= 100): ?>
                                                    <span class="badge badge-success">Tercapai</span>
                                                <?php elseif ($t['persentase'] >= 50): ?>
                                                    <span class="badge badge-warning">Berjalan</span>
                                                <?php else: ?>
                                                    <span class="badge badge-danger">Kurang</span>
                                                <?php endif; ?>
                                            </td>
                                        </tr>
                                        <?php endforeach; ?>
                                        <?php if (empty($target)): ?>
                                        <tr>
                                            <td colspan="5" class="text-center">Belum ada target penjualan</td>
                                        </tr>
                                        <?php endif; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Quick Actions -->
            <div class="row mt-20">
                <div class="col-lg-12">
                    <div class="panel panel-default">
                        <div class="panel-heading">
                            <i class="fa fa-bolt"></i> Aksi Cepat
                        </div>
                        <div class="panel-body">
                            <a href="?hal=page/menu.php" class="btn btn-primary">
                                <i class="fa fa-utensils"></i> Kelola Menu
                            </a>
                            <a href="?hal=page/kas.php" class="btn btn-success">
                                <i class="fa fa-money-bill"></i> Catat Kas
                            </a>
                            <a href="?hal=page/hpp.php" class="btn btn-info">
                                <i class="fa fa-calculator"></i> Hitung HPP & BEP
                            </a>
                            <a href="?hal=page/export_produk.php" class="btn btn-warning">
                                <i class="fa fa-download"></i> Export Produk
                            </a>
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
