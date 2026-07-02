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
    header("Location: karyawan.php");
    exit;
}

$id = intval($_GET['id']);
$query = mysqli_query($conn, "SELECT karyawan.*, pengguna.username FROM karyawan LEFT JOIN pengguna ON karyawan.pengguna_id = pengguna.id WHERE karyawan.id = $id");

if (mysqli_num_rows($query) === 0) {
    header("Location: karyawan.php");
    exit;
}

$data = mysqli_fetch_assoc($query);

if (isset($_POST['submit'])) {
    $nik = mysqli_real_escape_string($conn, $_POST['nik']);
    $nama = mysqli_real_escape_string($conn, $_POST['nama']);
    $handphone = mysqli_real_escape_string($conn, $_POST['handphone']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $tanggal_masuk = mysqli_real_escape_string($conn, $_POST['tanggal_masuk']);
    $akun_opsi = $_POST['akun_opsi']; // 'keep', 'none', 'existing', 'new'

    $pengguna_id = $data['pengguna_id'] ? $data['pengguna_id'] : "NULL";
    
    mysqli_begin_transaction($conn);

    try {
        if ($akun_opsi === 'none') {
            $pengguna_id = "NULL";
        } elseif ($akun_opsi === 'existing') {
            $pengguna_id = intval($_POST['existing_pengguna_id']);
        } elseif ($akun_opsi === 'new') {
            $username = mysqli_real_escape_string($conn, $_POST['new_username']);
            $password = mysqli_real_escape_string($conn, $_POST['new_password']);

            // check duplicate username
            $check_user = mysqli_query($conn, "SELECT id FROM pengguna WHERE username = '$username'");
            if (mysqli_num_rows($check_user) > 0) {
                throw new Exception("Username sudah digunakan oleh akun lain!");
            }

            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $insert_user = mysqli_query($conn, "INSERT INTO pengguna (username, password, peran, login_terakhir) VALUES ('$username', '$hashed_password', 'USER', '0000-00-00 00:00:00')");
            if (!$insert_user) {
                throw new Exception("Gagal membuat akun pengguna baru: " . mysqli_error($conn));
            }
            $pengguna_id = mysqli_insert_id($conn);
        }

        // Update karyawan
        $update_karyawan = mysqli_query($conn, "UPDATE karyawan SET 
            nik = '$nik', 
            nama = '$nama', 
            handphone = '$handphone', 
            email = '$email', 
            tanggal_masuk = '$tanggal_masuk', 
            pengguna_id = $pengguna_id 
            WHERE id = $id");

        if (!$update_karyawan) {
            throw new Exception("Gagal memperbarui data karyawan: " . mysqli_error($conn));
        }

        mysqli_commit($conn);
        header("Location: karyawan.php");
        exit;

    } catch (Exception $e) {
        mysqli_rollback($conn);
        $error = $e->getMessage();
    }
}

// Get available (unlinked) user accounts plus the current linked user account if exists
$curr_linked = $data['pengguna_id'] ? intval($data['pengguna_id']) : 0;
$query_users = mysqli_query($conn, "SELECT id, username FROM pengguna WHERE peran = 'USER' AND (id = $curr_linked OR id NOT IN (SELECT pengguna_id FROM karyawan WHERE pengguna_id IS NOT NULL)) ORDER BY username ASC");
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Edit Karyawan | PRAKTIKUM FTI UNISKA</title>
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
                            <h1>Edit Data Karyawan</h1>
                        </div>
                        <div class="col-sm-6">
                            <ol class="breadcrumb float-sm-right">
                                <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                                <li class="breadcrumb-item"><a href="karyawan.php">Karyawan</a></li>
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
                        <div class="col-md-8">
                            <div class="card card-warning">
                                <div class="card-header">
                                    <h3 class="card-title" style="color: #fff;">Form Edit Karyawan</h3>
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
                                        
                                        <h5 class="text-primary mb-3">Informasi Pribadi</h5>
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="nik">NIK (Nomor Induk Karyawan)</label>
                                                    <input type="text" class="form-control" id="nik" name="nik" value="<?php echo htmlspecialchars($data['nik']); ?>" required>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="nama">Nama Lengkap</label>
                                                    <input type="text" class="form-control" id="nama" name="nama" value="<?php echo htmlspecialchars($data['nama']); ?>" required>
                                                </div>
                                            </div>
                                        </div>
                                        
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="handphone">No. Handphone</label>
                                                    <input type="text" class="form-control" id="handphone" name="handphone" value="<?php echo htmlspecialchars($data['handphone']); ?>" required>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="email">Alamat Email</label>
                                                    <input type="email" class="form-control" id="email" name="email" value="<?php echo htmlspecialchars($data['email']); ?>" required>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="tanggal_masuk">Tanggal Masuk Kerja</label>
                                                    <input type="date" class="form-control" id="tanggal_masuk" name="tanggal_masuk" value="<?php echo $data['tanggal_masuk']; ?>" required>
                                                </div>
                                            </div>
                                        </div>

                                        <hr>
                                        <h5 class="text-primary mb-3">Tautan Akun Login</h5>
                                        
                                        <?php if ($data['pengguna_id']) { ?>
                                            <div class="alert alert-info">
                                                Saat ini tertaut dengan akun: <strong><?php echo htmlspecialchars($data['username']); ?></strong>
                                            </div>
                                        <?php } else { ?>
                                            <div class="alert alert-light">
                                                Belum ada akun login yang tertaut dengan karyawan ini.
                                            </div>
                                        <?php } ?>

                                        <div class="form-group">
                                            <label>Opsi Akun Login</label>
                                            <div class="mt-2">
                                                <div class="form-check form-check-inline mr-4">
                                                    <input class="form-check-input" type="radio" name="akun_opsi" id="opsiKeep" value="keep" checked onclick="toggleAkunFields()">
                                                    <label class="form-check-label" for="opsiKeep">Pertahankan Status Saat Ini</label>
                                                </div>
                                                <div class="form-check form-check-inline mr-4">
                                                    <input class="form-check-input" type="radio" name="akun_opsi" id="opsiNone" value="none" onclick="toggleAkunFields()">
                                                    <label class="form-check-label" for="opsiNone">Hapus Tautan Akun</label>
                                                </div>
                                                <div class="form-check form-check-inline mr-4">
                                                    <input class="form-check-input" type="radio" name="akun_opsi" id="opsiExisting" value="existing" onclick="toggleAkunFields()">
                                                    <label class="form-check-label" for="opsiExisting">Tautkan ke Akun Lain</label>
                                                </div>
                                                <div class="form-check form-check-inline">
                                                    <input class="form-check-input" type="radio" name="akun_opsi" id="opsiNew" value="new" onclick="toggleAkunFields()">
                                                    <label class="form-check-label" for="opsiNew">Buat Akun Baru & Tautkan</label>
                                                </div>
                                            </div>
                                        </div>

                                        <div id="existingAkunSection" class="form-group d-none">
                                            <label for="existing_pengguna_id">Daftar Akun Pengguna Tersedia</label>
                                            <select class="form-control" name="existing_pengguna_id" id="existing_pengguna_id">
                                                <option value="">-- Pilih Akun --</option>
                                                <?php while ($u = mysqli_fetch_assoc($query_users)) { ?>
                                                    <option value="<?php echo $u['id']; ?>" <?php echo ($u['id'] == $data['pengguna_id']) ? 'selected' : ''; ?>><?php echo htmlspecialchars($u['username']); ?></option>
                                                <?php } ?>
                                            </select>
                                        </div>

                                        <div id="newAkunSection" class="d-none">
                                            <div class="row">
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label for="new_username">Username Baru</label>
                                                        <input type="text" class="form-control" id="new_username" name="new_username" placeholder="Masukkan username baru">
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label for="new_password">Password Baru</label>
                                                        <input type="password" class="form-control" id="new_password" name="new_password" placeholder="Masukkan password baru">
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- /.card-body -->
                                    <div class="card-footer">
                                        <button type="submit" name="submit" class="btn btn-warning" style="color: #fff;">Simpan Perubahan</button>
                                        <a href="karyawan.php" class="btn btn-secondary">Kembali</a>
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
    <script>
        function toggleAkunFields() {
            var opsi = document.querySelector('input[name="akun_opsi"]:checked').value;
            var existingSec = document.getElementById('existingAkunSection');
            var newSec = document.getElementById('newAkunSection');
            
            var existingInput = document.getElementById('existing_pengguna_id');
            var newUsername = document.getElementById('new_username');
            var newPassword = document.getElementById('new_password');

            if (opsi === 'keep' || opsi === 'none') {
                existingSec.classList.add('d-none');
                newSec.classList.add('d-none');
                existingInput.removeAttribute('required');
                newUsername.removeAttribute('required');
                newPassword.removeAttribute('required');
            } else if (opsi === 'existing') {
                existingSec.classList.remove('d-none');
                newSec.classList.add('d-none');
                existingInput.setAttribute('required', 'required');
                newUsername.removeAttribute('required');
                newPassword.removeAttribute('required');
            } else if (opsi === 'new') {
                existingSec.classList.add('d-none');
                newSec.classList.remove('d-none');
                existingInput.removeAttribute('required');
                newUsername.setAttribute('required', 'required');
                newPassword.setAttribute('required', 'required');
            }
        }
    </script>
</body>

</html>
