-- Migration file untuk fitur tambahan KSR Admin
-- Fitur: Multi Cabang, HPP, BEP, Target Penjualan, Kas, Export Import Produk

-- ============================================
-- 1. TABEL MULTI CABANG
-- ============================================
CREATE TABLE IF NOT EXISTS `tb_cabang` (
  `id_cabang` int(11) NOT NULL AUTO_INCREMENT,
  `kode_cabang` varchar(20) NOT NULL,
  `nama_cabang` varchar(100) NOT NULL,
  `alamat` text NOT NULL,
  `telepon` varchar(20) DEFAULT NULL,
  `email` varchar(50) DEFAULT NULL,
  `status` enum('1','0') DEFAULT '1',
  `tgl_dibuat` date NOT NULL,
  PRIMARY KEY (`id_cabang`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================
-- 2. TABEL HPP (Harga Pokok Penjualan) PER PRODUK
-- ============================================
CREATE TABLE IF NOT EXISTS `tb_hpp` (
  `id_hpp` int(11) NOT NULL AUTO_INCREMENT,
  `id_item` int(11) NOT NULL,
  `harga_beli` decimal(15,2) NOT NULL DEFAULT 0,
  `harga_modal` decimal(15,2) NOT NULL DEFAULT 0,
  `biaya_lain` decimal(15,2) DEFAULT 0,
  `total_hpp` decimal(15,2) NOT NULL DEFAULT 0,
  `margin_keuntungan` decimal(5,2) DEFAULT 0,
  `tanggal_update` date NOT NULL,
  `id_cabang` int(11) DEFAULT NULL,
  PRIMARY KEY (`id_hpp`),
  KEY `id_item` (`id_item`),
  KEY `id_cabang` (`id_cabang`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================
-- 3. TABEL BEP (Break Even Point) PER PRODUK
-- ============================================
CREATE TABLE IF NOT EXISTS `tb_bep_produk` (
  `id_bep` int(11) NOT NULL AUTO_INCREMENT,
  `id_item` int(11) NOT NULL,
  `id_cabang` int(11) DEFAULT NULL,
  `fixed_cost` decimal(15,2) NOT NULL DEFAULT 0,
  `variable_cost` decimal(15,2) NOT NULL DEFAULT 0,
  `harga_jual` decimal(15,2) NOT NULL DEFAULT 0,
  `bep_unit` int(11) DEFAULT 0,
  `bep_rupiah` decimal(15,2) DEFAULT 0,
  `periode` varchar(20) DEFAULT 'bulanan',
  `tanggal_kalkulasi` date NOT NULL,
  PRIMARY KEY (`id_bep`),
  KEY `id_item` (`id_item`),
  KEY `id_cabang` (`id_cabang`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================
-- 4. TABEL TARGET PENJUALAN
-- ============================================
CREATE TABLE IF NOT EXISTS `tb_target_penjualan` (
  `id_target` int(11) NOT NULL AUTO_INCREMENT,
  `id_cabang` int(11) DEFAULT NULL,
  `id_item` int(11) DEFAULT NULL,
  `jenis_target` enum('harian','mingguan','bulanan','tahunan') NOT NULL,
  `target_qty` int(11) DEFAULT 0,
  `target_nominal` decimal(15,2) DEFAULT 0,
  `realisasi_qty` int(11) DEFAULT 0,
  `realisasi_nominal` decimal(15,2) DEFAULT 0,
  `periode_start` date NOT NULL,
  `periode_end` date NOT NULL,
  `status` enum('aktif','selesai','tidak_tercapai') DEFAULT 'aktif',
  `tanggal_dibuat` date NOT NULL,
  PRIMARY KEY (`id_target`),
  KEY `id_cabang` (`id_cabang`),
  KEY `id_item` (`id_item`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================
-- 5. TABEL PENCATATAN KAS
-- ============================================
CREATE TABLE IF NOT EXISTS `tb_kas` (
  `id_kas` int(11) NOT NULL AUTO_INCREMENT,
  `id_cabang` int(11) DEFAULT NULL,
  `jenis_transaksi` enum('masuk','keluar') NOT NULL,
  `kategori` varchar(50) NOT NULL,
  `keterangan` text,
  `jumlah` decimal(15,2) NOT NULL DEFAULT 0,
  `saldo_sebelum` decimal(15,2) DEFAULT 0,
  `saldo_setelah` decimal(15,2) DEFAULT 0,
  `tanggal` date NOT NULL,
  `jam` time NOT NULL,
  `id_user` int(11) DEFAULT NULL,
  `bukti_transaksi` varchar(100) DEFAULT NULL,
  PRIMARY KEY (`id_kas`),
  KEY `id_cabang` (`id_cabang`),
  KEY `id_user` (`id_user`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================
-- 6. TABEL SALDO KAS PER CABANG
-- ============================================
CREATE TABLE IF NOT EXISTS `tb_saldo_kas` (
  `id_saldo` int(11) NOT NULL AUTO_INCREMENT,
  `id_cabang` int(11) NOT NULL,
  `saldo_awal` decimal(15,2) DEFAULT 0,
  `saldo_akhir` decimal(15,2) DEFAULT 0,
  `tanggal` date NOT NULL,
  `keterangan` text,
  PRIMARY KEY (`id_saldo`),
  KEY `id_cabang` (`id_cabang`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================
-- 7. UPDATE TABEL tb_item - TAMBAH KOLOM BARU
-- ============================================
ALTER TABLE `tb_item` 
ADD COLUMN `id_cabang` int(11) DEFAULT NULL AFTER `ket`,
ADD COLUMN `stok` int(11) DEFAULT 0 AFTER `id_cabang`,
ADD COLUMN `satuan` varchar(20) DEFAULT 'pcs' AFTER `stok`,
ADD COLUMN `min_stok` int(11) DEFAULT 5 AFTER `satuan`,
ADD COLUMN `barcode` varchar(50) DEFAULT NULL AFTER `min_stok`;

-- ============================================
-- 8. TABEL STOK OPNAME
-- ============================================
CREATE TABLE IF NOT EXISTS `tb_stok_opname` (
  `id_opname` int(11) NOT NULL AUTO_INCREMENT,
  `id_cabang` int(11) DEFAULT NULL,
  `id_item` int(11) NOT NULL,
  `stok_sistem` int(11) NOT NULL DEFAULT 0,
  `stok_fisik` int(11) NOT NULL DEFAULT 0,
  `selisih` int(11) DEFAULT 0,
  `keterangan` text,
  `tanggal` date NOT NULL,
  `id_user` int(11) DEFAULT NULL,
  PRIMARY KEY (`id_opname`),
  KEY `id_cabang` (`id_cabang`),
  KEY `id_item` (`id_item`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================
-- 9. TABEL SUPPLIER
-- ============================================
CREATE TABLE IF NOT EXISTS `tb_supplier` (
  `id_supplier` int(11) NOT NULL AUTO_INCREMENT,
  `nama_supplier` varchar(100) NOT NULL,
  `alamat` text,
  `telepon` varchar(20) DEFAULT NULL,
  `email` varchar(50) DEFAULT NULL,
  `kontak_person` varchar(50) DEFAULT NULL,
  `id_cabang` int(11) DEFAULT NULL,
  `status` enum('1','0') DEFAULT '1',
  PRIMARY KEY (`id_supplier`),
  KEY `id_cabang` (`id_cabang`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================
-- 10. TABEL PEMBELIAN BAHAN BAKU
-- ============================================
CREATE TABLE IF NOT EXISTS `tb_pembelian` (
  `id_pembelian` int(11) NOT NULL AUTO_INCREMENT,
  `no_nota` varchar(50) NOT NULL,
  `id_supplier` int(11) DEFAULT NULL,
  `id_cabang` int(11) DEFAULT NULL,
  `total_pembelian` decimal(15,2) NOT NULL DEFAULT 0,
  `tanggal` date NOT NULL,
  `jam` time NOT NULL,
  `id_user` int(11) DEFAULT NULL,
  `keterangan` text,
  `status_bayar` enum('lunas','hutang') DEFAULT 'lunas',
  PRIMARY KEY (`id_pembelian`),
  KEY `id_supplier` (`id_supplier`),
  KEY `id_cabang` (`id_cabang`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================
-- 11. TABEL DETAIL PEMBELIAN
-- ============================================
CREATE TABLE IF NOT EXISTS `tb_detail_pembelian` (
  `id_detail` int(11) NOT NULL AUTO_INCREMENT,
  `id_pembelian` int(11) NOT NULL,
  `id_item` int(11) NOT NULL,
  `qty` int(11) NOT NULL DEFAULT 0,
  `harga_beli` decimal(15,2) NOT NULL DEFAULT 0,
  `subtotal` decimal(15,2) NOT NULL DEFAULT 0,
  PRIMARY KEY (`id_detail`),
  KEY `id_pembelian` (`id_pembelian`),
  KEY `id_item` (`id_item`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================
-- DATA AWAL UNTUK CABANG
-- ============================================
INSERT INTO `tb_cabang` (`kode_cabang`, `nama_cabang`, `alamat`, `telepon`, `email`, `status`, `tgl_dibuat`) VALUES
('CAB-001', 'Cabang Pusat', 'Jl. Raya Utama No. 1', '021-1234567', 'pusat@ksr.com', '1', CURDATE());

-- ============================================
-- UPDATE TABEL tb_transaksi - TAMBAH KOLOM CABANG
-- ============================================
ALTER TABLE `tb_transaksi` 
ADD COLUMN `id_cabang` int(11) DEFAULT NULL AFTER `id_login`;

-- ============================================
-- UPDATE TABEL tb_detail_transaksi - TAMBAH KOLOM CABANG
-- ============================================
ALTER TABLE `tb_detail_transaksi` 
ADD COLUMN `id_cabang` int(11) DEFAULT NULL AFTER `keterangan`;

-- ============================================
-- TABEL LOG AKTIVITAS
-- ============================================
CREATE TABLE IF NOT EXISTS `tb_log_activity` (
  `id_log` int(11) NOT NULL AUTO_INCREMENT,
  `id_user` int(11) DEFAULT NULL,
  `id_cabang` int(11) DEFAULT NULL,
  `aktivitas` varchar(100) NOT NULL,
  `deskripsi` text,
  `tanggal` date NOT NULL,
  `jam` time NOT NULL,
  `ip_address` varchar(20) DEFAULT NULL,
  PRIMARY KEY (`id_log`),
  KEY `id_user` (`id_user`),
  KEY `id_cabang` (`id_cabang`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================
-- INDEXES UNTUK PERFORMANCE
-- ============================================
CREATE INDEX idx_transaksi_tanggal ON tb_transaksi(tgl_pembelian);
CREATE INDEX idx_transaksi_cabang ON tb_transaksi(id_cabang);
CREATE INDEX idx_detail_transaksi_tanggal ON tb_detail_transaksi(tanggalpembelian);
CREATE INDEX idx_detail_transaksi_cabang ON tb_detail_transaksi(id_cabang);
CREATE INDEX idx_item_cabang ON tb_item(id_cabang);
CREATE INDEX idx_kas_tanggal ON tb_kas(tanggal);
CREATE INDEX idx_kas_cabang ON tb_kas(id_cabang);
