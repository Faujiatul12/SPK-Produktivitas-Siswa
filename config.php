<?php
// Pastikan tulisannya huruf kecil semua dan pakai underscore sesuai gambar: spk_sistem
$conn = mysqli_connect("localhost", "root", "", "spk_hybrid");

if (!$conn) { 
    die("Koneksi gagal: " . mysqli_connect_error()); 
}
?>