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
    $bagian_id = intval($_POST['bagian_id']);
    $tanggal_mulai = mysqli_real_escape_string($conn, $_POST['tanggal_mulai']);

    if ($karyawan_id > 0 && $bagian_id > 0 && !empty($tanggal_mulai)) {
        // Option: we can check if there is an active placement on the same date, or we just insert
        $insert = mysqli_query($conn, "INSERT INTO karyawan_bagian (karyawan_id, bagian_id, tanggal_mulai) VALUES ($karyawan_id, $bagian_id, '$tanggal_mulai')");
        if ($insert) {
            $success_msg = "Berhasil menempatkan karyawan pada bagian baru!";
        } else {
            $error_msg = "Gagal memproses penempatan bagian: " . mysqli_error($conn);
        }
    } else {
        $error_msg = "Semua form input wajib diisi!";
    }
}

// Fetch lists for select elements
$list_karyawan = mysqli_query($conn, "SELECT id, nik, nama FROM karyawan ORDER BY nama ASC");
$list_bagian = mysqli_query($conn, "SELECT id, nama_bagian FROM bagian ORDER BY nama_bagian ASC");
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Karyawan Bagian | PRAKTIKUM FTI UNISKA</title>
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
                            <h1>Penempatan Bagian Karyawan</h1>
                        </div>
                        <div class="col-sm-6">
                            <ol class="breadcrumb float-sm-right">
                                <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                                <li class="breadcrumb-item active">Karyawan Bagian</li>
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
                                    <h3 class="card-title">Form Penempatan Bagian</h3>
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
                                            <label for="bagian_id">Pilih Bagian Kerja</label>
                                            <select class="form-control" name="bagian_id" id="bagian_id" required>
                                                <option value="">-- Pilih --</option>
                                                <?php while ($b = mysqli_fetch_assoc($list_bagian)) { ?>
                                                    <option value="<?php echo $b['id']; ?>"><?php echo htmlspecialchars($b['nama_bagian']); ?></option>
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
                                    <h3 class="card-title">Riwayat Bagian Karyawan</h3>
                                </div>
                                <div class="card-body">
                                    <table id="tabel-kb" class="table table-bordered table-striped">
                                        <thead>
                                            <tr>
                                                <th>No</th>
                                                <th>NIK</th>
                                                <th>Nama Karyawan</th>
                                                <th>Bagian</th>
                                                <th>Tanggal Mulai</th>
                                                <th class="text-center">Aksi</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            $no = 1;
                                            $query = mysqli_query($conn, "SELECT kb.id, k.nik, k.nama, b.nama_bagian, kb.tanggal_mulai 
                                                FROM karyawan_bagian kb 
                                                JOIN karyawan k ON kb.karyawan_id = k.id 
                                                JOIN bagian b ON kb.bagian_id = b.id 
                                                ORDER BY kb.id DESC");
                                            while ($row = mysqli_fetch_assoc($query)) {
                                            ?>
                                                <tr>
                                                    <td><?php echo $no++; ?></td>
                                                    <td><?php echo htmlspecialchars($row['nik']); ?></td>
                                                    <td><?php echo htmlspecialchars($row['nama']); ?></td>
                                                    <td><?php echo htmlspecialchars($row['nama_bagian']); ?></td>
                                                    <td><?php echo date('d-m-Y', strtotime($row['tanggal_mulai'])); ?></td>
                                                    <td class="text-center">
                                                        <a href="karyawan-bagian-hapus.php?id=<?php echo $row['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Hapus riwayat penempatan bagian ini?');"><i class="fas fa-trash mr-1"></i>Hapus</a>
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
            $("#tabel-kb").DataTable({
                "responsive": true,
                "lengthChange": true,
                "autoWidth": false
            });
        });
    </script>
</body>

</html>
