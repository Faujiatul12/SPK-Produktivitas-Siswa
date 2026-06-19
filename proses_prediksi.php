<?php
include 'config.php';

$id_kelas = isset($_GET['id_kelas']) ? intval($_GET['id_kelas']) : 1;
$python_path = "C:\\Users\\asus\\AppData\\Local\\Programs\\Python\\Python310\\python.exe";

// 1. Jalankan training dulu di background
shell_exec("$python_path python/train_model.py 2>&1");

// 2. Jalankan prediksi untuk menghitung ranking dan klaster siswa
$output = shell_exec("$python_path python/predict_siswa.py " . $id_kelas . " 2>&1");

// 3. Langsung alihkan ke halaman hasil
header("Location: hasil.php?msg=predicted");
exit();
?>