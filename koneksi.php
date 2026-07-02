<?php
$host = "localhost";
$username = "root";
$password = "";
$database = "uniska";
$port = 3308;

$conn = mysqli_connect($host, $username, $password, $database, $port);

// Periksa koneksi
if (mysqli_connect_errno()) {
    echo "Koneksi database gagal: " . mysqli_connect_error();
    exit();
}
?>