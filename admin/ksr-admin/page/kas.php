<?php
include '../dist/koneksi.php';
include '../inc/functions.php';

// Handle transaksi kas masuk
if (isset($_POST['kas_masuk'])) {
    $kategori = $_POST['kategori'];
    $jumlah = $_POST['jumlah'];
    $keterangan = $_POST['keterangan'];
    $id_cabang = $_POST['id_cabang'];
    $id_user = 1; // Dari session
    
    if (catatKas('masuk', $kategori, $jumlah, $keterangan, $id_cabang, $id_user, $connect)) {
        $success = "Transaksi kas masuk berhasil dicatat!";
    } else {
        $error = "Gagal mencatat transaksi kas masuk";
    }
}

// Handle transaksi kas keluar
if (isset($_POST['kas_keluar'])) {
    $kategori = $_POST['kategori'];
    $jumlah = $_POST['jumlah'];
    $keterangan = $_POST['keterangan'];
    $id_cabang = $_POST['id_cabang'];
    $id_user = 1; // Dari session
    
    if (catatKas('keluar', $kategori, $jumlah, $keterangan, $id_cabang, $id_user, $connect)) {
        $success = "Transaksi kas keluar berhasil dicatat!";
    } else {
        $error = "Gagal mencatat transaksi kas keluar";
    }
}

// Get saldo kas
$saldo_kas = getSaldoKas(null, $connect);

// Get riwayat kas
$riwayat_kas = mysqli_query($connect, "
    SELECT k.*, c.nama_cabang, u.username
    FROM tb_kas k
    LEFT JOIN tb_cabang c ON k.id_cabang = c.id_cabang
    LEFT JOIN tb_user u ON k.id_user = u.id_user
    ORDER BY k.tanggal DESC, k.jam DESC
    LIMIT 50
");

// Get cabang
$cabangs = mysqli_query($connect, "SELECT * FROM tb_cabang WHERE status = '1'");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pencatatan Kas - KSR Admin</title>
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
                        <i class="fa fa-wallet"></i> Pencatatan Kas
                    </h1>
                </div>
            </div>
            
            <?php if (isset($success)): ?>
            <div class="alert alert-success"><?= $success; ?></div>
            <?php endif; ?>
            
            <?php if (isset($error)): ?>
            <div class="alert alert-danger"><?= $error; ?></div>
            <?php endif; ?>
            
            <!-- Saldo Overview -->
            <div class="row">
                <div class="col-md-4">
                    <div class="stats-card success">
                        <div class="icon"><i class="fa fa-arrow-down"></i></div>
                        <div class="label">Total Masuk</div>
                        <div class="value"><?= rupiah($saldo_kas['total_masuk']); ?></div>
                    </div>
                </div>
                
                <div class="col-md-4">
                    <div class="stats-card danger">
                        <div class="icon"><i class="fa fa-arrow-up"></i></div>
                        <div class="label">Total Keluar</div>
                        <div class="value"><?= rupiah($saldo_kas['total_keluar']); ?></div>
                    </div>
                </div>
                
                <div class="col-md-4">
                    <div class="stats-card primary">
                        <div class="icon"><i class="fa fa-money-bill"></i></div>
                        <div class="label">Saldo Akhir</div>
                        <div class="value"><?= rupiah($saldo_kas['saldo']); ?></div>
                    </div>
                </div>
            </div>
            
            <div class="row mt-20">
                <!-- Form Kas Masuk -->
                <div class="col-lg-6">
                    <div class="panel panel-default">
                        <div class="panel-heading">
                            <i class="fa fa-plus-circle"></i> Kas Masuk
                        </div>
                        <div class="panel-body">
                            <form method="POST">
                                <div class="form-group">
                                    <label>Cabang</label>
                                    <select name="id_cabang" class="form-control">
                                        <?php while ($cabang = mysqli_fetch_assoc($cabangs)): ?>
                                        <option value="<?= $cabang['id_cabang']; ?>"><?= $cabang['nama_cabang']; ?></option>
                                        <?php endwhile; ?>
                                    </select>
                                </div>
                                
                                <div class="form-group">
                                    <label>Kategori</label>
                                    <select name="kategori" class="form-control" required>
                                        <option value="">-- Pilih Kategori --</option>
                                        <option value="Penjualan">Penjualan</option>
                                        <option value="Modal Awal">Modal Awal</option>
                                        <option value="Lain-lain">Lain-lain</option>
                                    </select>
                                </div>
                                
                                <div class="form-group">
                                    <label>Jumlah</label>
                                    <input type="number" name="jumlah" class="form-control" placeholder="0" step="0.01" required>
                                </div>
                                
                                <div class="form-group">
                                    <label>Keterangan</label>
                                    <textarea name="keterangan" class="form-control" rows="3" placeholder="Keterangan tambahan..."></textarea>
                                </div>
                                
                                <button type="submit" name="kas_masuk" class="btn btn-success">
                                    <i class="fa fa-plus"></i> Catat Kas Masuk
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
                
                <!-- Form Kas Keluar -->
                <div class="col-lg-6">
                    <div class="panel panel-default">
                        <div class="panel-heading">
                            <i class="fa fa-minus-circle"></i> Kas Keluar
                        </div>
                        <div class="panel-body">
                            <form method="POST">
                                <div class="form-group">
                                    <label>Cabang</label>
                                    <select name="id_cabang" class="form-control">
                                        <?php while ($cabang = mysqli_fetch_assoc($cabangs)): ?>
                                        <option value="<?= $cabang['id_cabang']; ?>"><?= $cabang['nama_cabang']; ?></option>
                                        <?php endwhile; ?>
                                    </select>
                                </div>
                                
                                <div class="form-group">
                                    <label>Kategori</label>
                                    <select name="kategori" class="form-control" required>
                                        <option value="">-- Pilih Kategori --</option>
                                        <option value="Pembelian Bahan">Pembelian Bahan</option>
                                        <option value="Biaya Operasional">Biaya Operasional</option>
                                        <option value="Gaji Karyawan">Gaji Karyawan</option>
                                        <option value="Listrik & Air">Listrik & Air</option>
                                        <option value="Sewa Tempat">Sewa Tempat</option>
                                        <option value="Maintenance">Maintenance</option>
                                        <option value="Lain-lain">Lain-lain</option>
                                    </select>
                                </div>
                                
                                <div class="form-group">
                                    <label>Jumlah</label>
                                    <input type="number" name="jumlah" class="form-control" placeholder="0" step="0.01" required>
                                </div>
                                
                                <div class="form-group">
                                    <label>Keterangan</label>
                                    <textarea name="keterangan" class="form-control" rows="3" placeholder="Keterangan tambahan..."></textarea>
                                </div>
                                
                                <button type="submit" name="kas_keluar" class="btn btn-danger">
                                    <i class="fa fa-minus"></i> Catat Kas Keluar
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Riwayat Transaksi -->
            <div class="row mt-20">
                <div class="col-lg-12">
                    <div class="panel panel-default">
                        <div class="panel-heading">
                            <i class="fa fa-history"></i> Riwayat Transaksi Kas
                        </div>
                        <div class="panel-body">
                            <div class="table-responsive">
                                <table class="table table-striped">
                                    <thead>
                                        <tr>
                                            <th>Tanggal</th>
                                            <th>Jenis</th>
                                            <th>Kategori</th>
                                            <th>Keterangan</th>
                                            <th>Cabang</th>
                                            <th>Jumlah</th>
                                            <th>Saldo</th>
                                            <th>User</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php while ($kas = mysqli_fetch_assoc($riwayat_kas)): ?>
                                        <tr>
                                            <td><?= tanggal_indo($kas['tanggal']) . ' ' . $kas['jam']; ?></td>
                                            <td>
                                                <?php if ($kas['jenis_transaksi'] == 'masuk'): ?>
                                                    <span class="badge badge-success">Masuk</span>
                                                <?php else: ?>
                                                    <span class="badge badge-danger">Keluar</span>
                                                <?php endif; ?>
                                            </td>
                                            <td><?= $kas['kategori']; ?></td>
                                            <td><?= $kas['keterangan']; ?></td>
                                            <td><?= $kas['nama_cabang'] ?? '-'; ?></td>
                                            <td align="right">
                                                <b style="color: <?= $kas['jenis_transaksi'] == 'masuk' ? 'green' : 'red'; ?>">
                                                    <?= rupiah($kas['jumlah']); ?>
                                                </b>
                                            </td>
                                            <td align="right"><?= rupiah($kas['saldo_setelah']); ?></td>
                                            <td><?= $kas['username'] ?? '-'; ?></td>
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
