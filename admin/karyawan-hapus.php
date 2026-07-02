<?php
session_start();
if ($_SESSION["peran"] == "USER") {
    header("Location: logout.php");
    exit;
}
if (!isset($_SESSION["login"])) {
    header("Location: ../index.php");
    exit;
}

include '../koneksi.php';

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    
    // Begin transaction to delete karyawan and its corresponding table entries if not covered by cascade
    $delete = mysqli_query($conn, "DELETE FROM karyawan WHERE id = $id");
    if ($delete) {
        header("Location: karyawan.php");
        exit;
    } else {
        echo "<script>alert('Gagal menghapus data karyawan. Terjadi kesalahan pada database.'); window.location='karyawan.php';</script>";
        exit;
    }
} else {
    header("Location: karyawan.php");
    exit;
}
?>
