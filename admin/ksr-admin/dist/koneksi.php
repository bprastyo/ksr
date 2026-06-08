<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "kasir";

// Menggunakan MySQLi dengan error reporting
$connect = mysqli_connect($host, $user, $pass, $db);

if (!$connect) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

// Set charset ke UTF-8
mysqli_set_charset($connect, "utf8");

// Helper function untuk query
function query($sql) {
    global $connect;
    $result = mysqli_query($connect, $sql);
    if (!$result) {
        die("Query error: " . mysqli_error($connect));
    }
    return $result;
}

// Helper function untuk redirect
function redirect($url) {
    header("Location: $url");
    exit();
}

// Helper function untuk format rupiah
function rupiah($angka) {
    return "Rp. " . number_format($angka, 0, ',', '.');
}

// Helper function untuk format tanggal Indonesia
function tanggal_indo($tanggal) {
    $bulan = array(
        1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
        'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
    );
    $pecahkan = explode('-', $tanggal);
    return $pecahkan[2] . ' ' . $bulan[(int)$pecahkan[1]] . ' ' . $pecahkan[0];
}
?>
