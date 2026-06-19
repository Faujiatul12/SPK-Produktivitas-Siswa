<?php
include 'config.php';

// 1. Matikan pengecekan foreign key sementara agar proses hapus lancar tanpa error
mysqli_query($conn, "SET FOREIGN_KEY_CHECKS = 0");

// 2. Kosongkan semua tabel data siswa dan tabel hasil perhitungan lama
mysqli_query($conn, "TRUNCATE TABLE hasil_spk");
mysqli_query($conn, "TRUNCATE TABLE nilai_siswa");
mysqli_query($conn, "TRUNCATE TABLE siswa");

// 3. Reset status model training kembali ke awal
mysqli_query($conn, "UPDATE status_model SET is_trained = 0 WHERE id = 1");

// 4. Hidupkan kembali pengecekan foreign key
mysqli_query($conn, "SET FOREIGN_KEY_CHECKS = 1");

// 5. Kembalikan pengguna ke halaman input siswa dengan status sukses reset
header("Location: siswa.php?msg=resetted");
exit();
?>