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
    
    $delete = mysqli_query($conn, "DELETE FROM karyawan_bagian WHERE id = $id");
    if ($delete) {
        header("Location: karyawan-bagian.php");
        exit;
    } else {
        echo "<script>alert('Gagal menghapus data penempatan bagian. Terjadi kesalahan pada database.'); window.location='karyawan-bagian.php';</script>";
        exit;
    }
} else {
    header("Location: karyawan-bagian.php");
    exit;
}
?>
