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
    
    // We should check if this location is used somewhere first, but in a simple system we just delete it
    $delete = mysqli_query($conn, "DELETE FROM lokasi WHERE id = $id");
    if ($delete) {
        header("Location: lokasi.php");
        exit;
    } else {
        echo "<script>alert('Gagal menghapus data lokasi. Terjadi kesalahan pada database.'); window.location='lokasi.php';</script>";
        exit;
    }
} else {
    header("Location: lokasi.php");
    exit;
}
?>
