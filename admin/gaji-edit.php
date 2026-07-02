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
    header("Location: gaji.php");
    exit;
}

$id = intval($_GET['id']);
$query = mysqli_query($conn, "SELECT g.*, k.nama, k.nik FROM gaji g JOIN karyawan k ON g.karyawan_id = k.id WHERE g.id = $id");

if (mysqli_num_rows($query) === 0) {
    header("Location: gaji.php");
    exit;
}

$data = mysqli_fetch_assoc($query);

if (isset($_POST['submit'])) {
    $potongan = intval($_POST['potongan']);
    $gaji_pokok = $data['gaji_pokok'];
    $tunjangan = $data['tunjangan'];
    $gaji_bersih = ($gaji_pokok + $tunjangan) - $potongan;

    $update = mysqli_query($conn, "UPDATE gaji SET potongan = $potongan, gaji_bersih = $gaji_bersih WHERE id = $id");
    if ($update) {
        header("Location: gaji.php");
        exit;
    } else {
        $error_msg = "Gagal memperbarui data gaji: " . mysqli_error($conn);
    }
}

// Month array helper
$bulan_array = [
    "01" => "Januari", "02" => "Februari", "03" => "Maret", "04" => "April",
    "05" => "Mei", "06" => "Juni", "07" => "Juli", "08" => "Agustus",
    "09" => "September", "10" => "Oktober", "11" => "November", "12" => "Desember"
];
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Edit Gaji | PRAKTIKUM FTI UNISKA</title>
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
                            <h1>Edit Gaji Karyawan</h1>
                        </div>
                        <div class="col-sm-6">
                            <ol class="breadcrumb float-sm-right">
                                <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                                <li class="breadcrumb-item"><a href="gaji.php">Gaji</a></li>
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
                                    <h3 class="card-title" style="color: #fff;">Form Edit Rincian Gaji</h3>
                                </div>
                                <!-- /.card-header -->
                                <form action="" method="post">
                                    <div class="card-body">
                                        <?php if (isset($error_msg)) { ?>
                                            <div class="alert alert-danger alert-dismissible">
                                                <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                                                <h5><i class="icon fas fa-ban"></i> Error!</h5>
                                                <?php echo $error_msg; ?>
                                            </div>
                                        <?php } ?>

                                        <h5 class="text-primary mb-3">Informasi Karyawan & Periode</h5>
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label>Nama Karyawan</label>
                                                    <input type="text" class="form-control" value="<?php echo htmlspecialchars($data['nama'] . ' (' . $data['nik'] . ')'); ?>" readonly>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label>Periode Gaji</label>
                                                    <input type="text" class="form-control" value="<?php echo $bulan_array[$data['bulan']] . ' ' . $data['tahun']; ?>" readonly>
                                                </div>
                                            </div>
                                        </div>

                                        <hr>
                                        <h5 class="text-primary mb-3">Detail Rincian Gaji</h5>

                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label>Gaji Pokok (Rp)</label>
                                                    <input type="text" class="form-control" id="gaji_pokok_disp" readonly value="Rp <?php echo number_format($data['gaji_pokok'], 0, ',', '.'); ?>">
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label>Tunjangan Jabatan (Rp)</label>
                                                    <input type="text" class="form-control" id="tunjangan_disp" readonly value="Rp <?php echo number_format($data['tunjangan'], 0, ',', '.'); ?>">
                                                </div>
                                            </div>
                                        </div>

                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="potongan">Potongan Lainnya (Rp)</label>
                                                    <input type="number" class="form-control" id="potongan" name="potongan" value="<?php echo $data['potongan']; ?>" min="0" onkeyup="calculateNetSalary()" onchange="calculateNetSalary()">
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="gaji_bersih_disp">Gaji Bersih Diterima (Rp)</label>
                                                    <input type="text" class="form-control font-weight-bold" id="gaji_bersih_disp" readonly value="Rp <?php echo number_format($data['gaji_bersih'], 0, ',', '.'); ?>" style="background-color: #e9ecef;">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="card-footer">
                                        <button type="submit" name="submit" class="btn btn-warning" style="color: #fff;">Simpan Perubahan</button>
                                        <a href="gaji.php" class="btn btn-secondary">Kembali</a>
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
        const gapok = <?php echo $data['gaji_pokok']; ?>;
        const tunjangan = <?php echo $data['tunjangan']; ?>;

        function formatRupiah(number) {
            return new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', minimumFractionDigits: 0 }).format(number);
        }

        function calculateNetSalary() {
            const potongan = parseInt(document.getElementById('potongan').value) || 0;
            const netDisp = document.getElementById('gaji_bersih_disp');
            const net = (gapok + tunjangan) - potongan;
            netDisp.value = formatRupiah(net);
        }
    </script>
</body>

</html>
