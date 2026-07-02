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

if (!isset($_GET['id'])) {
    header("Location: jabatan.php");
    exit;
}

$id = intval($_GET['id']);
$query = mysqli_query($conn, "SELECT * FROM jabatan WHERE id = $id");

if (mysqli_num_rows($query) === 0) {
    header("Location: jabatan.php");
    exit;
}

$data = mysqli_fetch_assoc($query);

if (isset($_POST['submit'])) {
    $nama_jabatan = mysqli_real_escape_string($conn, $_POST['nama_jabatan']);
    $gaji_pokok = intval($_POST['gaji_pokok']);
    $tunjangan_jabatan = intval($_POST['tunjangan_jabatan']);

    if (!empty($nama_jabatan)) {
        $update = mysqli_query($conn, "UPDATE jabatan SET nama_jabatan = '$nama_jabatan', gaji_pokok = $gaji_pokok, tunjangan_jabatan = $tunjangan_jabatan WHERE id = $id");
        if ($update) {
            header("Location: jabatan.php");
            exit;
        } else {
            $error = "Gagal memperbarui data: " . mysqli_error($conn);
        }
    } else {
        $error = "Nama jabatan tidak boleh kosong!";
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Edit Jabatan | PRAKTIKUM FTI UNISKA</title>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
    <link rel="stylesheet" href="../plugins/fontawesome-free/css/all.min.css">
    <link rel="stylesheet" href="../dist/css/adminlte.min.css">
</head>

<body class="hold-transition sidebar-mini">
    <div class="wrapper">

        <?php include "asset-admin/theme-header.php"; ?>

        <?php include "asset-admin/theme-sidebar.php"; ?>

        <!-- Content Wrapper. Contains page content -->
        <div class="content-wrapper">
            <!-- Content Header (Page header) -->
            <section class="content-header">
                <div class="container-fluid">
                    <div class="row mb-2">
                        <div class="col-sm-6">
                            <h1>Edit Data Jabatan</h1>
                        </div>
                        <div class="col-sm-6">
                            <ol class="breadcrumb float-sm-right">
                                <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                                <li class="breadcrumb-item"><a href="jabatan.php">Jabatan</a></li>
                                <li class="breadcrumb-item active">Edit</li>
                            </ol>
                        </div>
                    </div>
                </div><!-- /.container-fluid -->
            </section>

            <!-- Main content -->
            <section class="content">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="card card-warning">
                                <div class="card-header">
                                    <h3 class="card-title" style="color: #fff;">Form Edit Jabatan</h3>
                                </div>
                                <!-- /.card-header -->
                                <form action="" method="post">
                                    <div class="card-body">
                                        <?php if (isset($error)) { ?>
                                            <div class="alert alert-danger alert-dismissible">
                                                <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                                                <h5><i class="icon fas fa-ban"></i> Error!</h5>
                                                <?php echo $error; ?>
                                            </div>
                                        <?php } ?>
                                        <div class="form-group">
                                            <label for="nama_jabatan">Nama Jabatan</label>
                                            <input type="text" class="form-control" id="nama_jabatan" name="nama_jabatan" value="<?php echo htmlspecialchars($data['nama_jabatan']); ?>" required>
                                        </div>
                                        <div class="form-group">
                                            <label for="gaji_pokok">Gaji Pokok (Rp)</label>
                                            <input type="number" class="form-control" id="gaji_pokok" name="gaji_pokok" value="<?php echo $data['gaji_pokok']; ?>" required min="0">
                                        </div>
                                        <div class="form-group">
                                            <label for="tunjangan_jabatan">Tunjangan Jabatan (Rp)</label>
                                            <input type="number" class="form-control" id="tunjangan_jabatan" name="tunjangan_jabatan" value="<?php echo $data['tunjangan_jabatan']; ?>" required min="0">
                                        </div>
                                    </div>
                                    <!-- /.card-body -->
                                    <div class="card-footer">
                                        <button type="submit" name="submit" class="btn btn-warning" style="color: #fff;">Simpan Perubahan</button>
                                        <a href="jabatan.php" class="btn btn-secondary">Kembali</a>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        </div>

        <?php include "asset-admin/theme-footer.php"; ?>

    </div>

    <!-- jQuery -->
    <script src="../plugins/jquery/jquery.min.js"></script>
    <!-- Bootstrap 4 -->
    <script src="../plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
    <!-- AdminLTE App -->
    <script src="../dist/js/adminlte.min.js"></script>
</body>

</html>
