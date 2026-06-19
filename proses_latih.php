<?php
include 'config.php';

$python_path = "C:\\Users\\asus\\AppData\\Local\\Programs\\Python\\Python310\\python.exe";

$output = shell_exec("$python_path python/train_model.py 2>&1");

// echo "<pre>$output</pre>"; die();

header("Location: siswa.php?msg=trained");
exit();
?>