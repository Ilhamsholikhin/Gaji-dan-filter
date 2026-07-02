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
    
    $delete = mysqli_query($conn, "DELETE FROM bagian WHERE id = $id");
    if ($delete) {
        header("Location: bagian.php");
        exit;
    } else {
        echo "<script>alert('Gagal menghapus data bagian. Terjadi kesalahan pada database.'); window.location='bagian.php';</script>";
        exit;
    }
} else {
    header("Location: bagian.php");
    exit;
}
?>
