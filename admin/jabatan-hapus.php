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
    
    $delete = mysqli_query($conn, "DELETE FROM jabatan WHERE id = $id");
    if ($delete) {
        header("Location: jabatan.php");
        exit;
    } else {
        echo "<script>alert('Gagal menghapus data jabatan. Terjadi kesalahan pada database.'); window.location='jabatan.php';</script>";
        exit;
    }
} else {
    header("Location: jabatan.php");
    exit;
}
?>
