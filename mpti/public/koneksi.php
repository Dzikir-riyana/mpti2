<?php
$host = "localhost";
$user = "root"; // Sesuaikan user database (biasanya root)
$pass = "";     // Sesuaikan password (biasanya kosong di XAMPP)
$db   = "db_desa_pripih";

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

// Fungsi bantu untuk format Rupiah
function formatRupiah($angka){
    return "Rp " . number_format($angka,2,',','.');
}
?>
