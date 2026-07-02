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

if (isset($_POST['submit'])) {
    $karyawan_id = intval($_POST['karyawan_id']);
    $jabatan_id = intval($_POST['jabatan_id']);
    $tanggal_mulai = mysqli_real_escape_string($conn, $_POST['tanggal_mulai']);

    if ($karyawan_id > 0 && $jabatan_id > 0 && !empty($tanggal_mulai)) {
        $insert = mysqli_query($conn, "INSERT INTO karyawan_jabatan (karyawan_id, jabatan_id, tanggal_mulai) VALUES ($karyawan_id, $jabatan_id, '$tanggal_mulai')");
        if ($insert) {
            $success_msg = "Berhasil menempatkan karyawan pada jabatan baru!";
        } else {
            $error_msg = "Gagal memproses penempatan jabatan: " . mysqli_error($conn);
        }
    } else {
        $error_msg = "Semua form input wajib diisi!";
    }
}

$list_karyawan = mysqli_query($conn, "SELECT id, nik, nama FROM karyawan ORDER BY nama ASC");
$list_jabatan = mysqli_query($conn, "SELECT id, nama_jabatan FROM jabatan ORDER BY nama_jabatan ASC");
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Karyawan Jabatan | PRAKTIKUM FTI UNISKA</title>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
    <link rel="stylesheet" href="../plugins/fontawesome-free/css/all.min.css">
    <link rel="stylesheet" href="../plugins/datatables-bs4/css/dataTables.bootstrap4.min.css">
    <link rel="stylesheet" href="../plugins/datatables-responsive/css/responsive.bootstrap4.min.css">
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
                            <h1>Penempatan Jabatan Karyawan</h1>
                        </div>
                        <div class="col-sm-6">
                            <ol class="breadcrumb float-sm-right">
                                <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                                <li class="breadcrumb-item active">Karyawan Jabatan</li>
                            </ol>
                        </div>
                    </div>
                </div><!-- /.container-fluid -->
            </section>

            <!-- Main content -->
            <section class="content">
                <div class="container-fluid">
                    <div class="row">
                        <!-- Form Section -->
                        <div class="col-md-4">
                            <div class="card card-primary">
                                <div class="card-header">
                                    <h3 class="card-title">Form Penempatan Jabatan</h3>
                                </div>
                                <form action="" method="post">
                                    <div class="card-body">
                                        <?php if (isset($error_msg)) { ?>
                                            <div class="alert alert-danger alert-dismissible">
                                                <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                                                <?php echo $error_msg; ?>
                                            </div>
                                        <?php } ?>
                                        <?php if (isset($success_msg)) { ?>
                                            <div class="alert alert-success alert-dismissible">
                                                <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                                                <?php echo $success_msg; ?>
                                            </div>
                                        <?php } ?>

                                        <div class="form-group">
                                            <label for="karyawan_id">Pilih Karyawan</label>
                                            <select class="form-control" name="karyawan_id" id="karyawan_id" required>
                                                <option value="">-- Pilih --</option>
                                                <?php while ($k = mysqli_fetch_assoc($list_karyawan)) { ?>
                                                    <option value="<?php echo $k['id']; ?>"><?php echo htmlspecialchars($k['nama'] . ' (' . $k['nik'] . ')'); ?></option>
                                                <?php } ?>
                                            </select>
                                        </div>

                                        <div class="form-group">
                                            <label for="jabatan_id">Pilih Jabatan Kerja</label>
                                            <select class="form-control" name="jabatan_id" id="jabatan_id" required>
                                                <option value="">-- Pilih --</option>
                                                <?php while ($j = mysqli_fetch_assoc($list_jabatan)) { ?>
                                                    <option value="<?php echo $j['id']; ?>"><?php echo htmlspecialchars($j['nama_jabatan']); ?></option>
                                                <?php } ?>
                                            </select>
                                        </div>

                                        <div class="form-group">
                                            <label for="tanggal_mulai">Tanggal Mulai Berlaku</label>
                                            <input type="date" class="form-control" id="tanggal_mulai" name="tanggal_mulai" value="<?php echo date('Y-m-d'); ?>" required>
                                        </div>
                                    </div>
                                    <div class="card-footer">
                                        <button type="submit" name="submit" class="btn btn-primary btn-block">Simpan Penempatan</button>
                                    </div>
                                </form>
                            </div>
                        </div>

                        <!-- Data List Section -->
                        <div class="col-md-8">
                            <div class="card">
                                <div class="card-header bg-dark">
                                    <h3 class="card-title">Riwayat Jabatan Karyawan</h3>
                                </div>
                                <div class="card-body">
                                    <table id="tabel-kj" class="table table-bordered table-striped">
                                        <thead>
                                            <tr>
                                                <th>No</th>
                                                <th>NIK</th>
                                                <th>Nama Karyawan</th>
                                                <th>Jabatan</th>
                                                <th>Gaji Pokok</th>
                                                <th>Tunjangan</th>
                                                <th>Tanggal Mulai</th>
                                                <th class="text-center">Aksi</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            $no = 1;
                                            $query = mysqli_query($conn, "SELECT kj.id, k.nik, k.nama, j.nama_jabatan, j.gaji_pokok, j.tunjangan_jabatan, kj.tanggal_mulai 
                                                FROM karyawan_jabatan kj 
                                                JOIN karyawan k ON kj.karyawan_id = k.id 
                                                JOIN jabatan j ON kj.jabatan_id = j.id 
                                                ORDER BY kj.id DESC");
                                            while ($row = mysqli_fetch_assoc($query)) {
                                            ?>
                                                <tr>
                                                    <td><?php echo $no++; ?></td>
                                                    <td><?php echo htmlspecialchars($row['nik']); ?></td>
                                                    <td><?php echo htmlspecialchars($row['nama']); ?></td>
                                                    <td><?php echo htmlspecialchars($row['nama_jabatan']); ?></td>
                                                    <td>Rp <?php echo number_format($row['gaji_pokok'], 0, ',', '.'); ?></td>
                                                    <td>Rp <?php echo number_format($row['tunjangan_jabatan'], 0, ',', '.'); ?></td>
                                                    <td><?php echo date('d-m-Y', strtotime($row['tanggal_mulai'])); ?></td>
                                                    <td class="text-center">
                                                        <a href="karyawan-jabatan-hapus.php?id=<?php echo $row['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Hapus riwayat penempatan jabatan ini?');"><i class="fas fa-trash mr-1"></i>Hapus</a>
                                                    </td>
                                                </tr>
                                            <?php } ?>
                                        </tbody>
                                    </table>
                                </div>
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
    <!-- DataTables  & Plugins -->
    <script src="../plugins/datatables/jquery.dataTables.min.js"></script>
    <script src="../plugins/datatables-bs4/js/dataTables.bootstrap4.min.js"></script>
    <script src="../plugins/datatables-responsive/js/dataTables.responsive.min.js"></script>
    <!-- AdminLTE App -->
    <script src="../dist/js/adminlte.min.js"></script>
    <script>
        $(function() {
            $("#tabel-kj").DataTable({
                "responsive": true,
                "lengthChange": true,
                "autoWidth": false
            });
        });
    </script>
</body>

</html>
