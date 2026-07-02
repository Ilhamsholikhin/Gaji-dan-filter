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

$jabatan_id = isset($_GET['jabatan_id']) ? intval($_GET['jabatan_id']) : 0;

$list_jabatan = mysqli_query($conn, "SELECT id, nama_jabatan FROM jabatan ORDER BY nama_jabatan ASC");
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Laporan Karyawan Berdasarkan Jabatan | PRAKTIKUM FTI UNISKA</title>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
    <link rel="stylesheet" href="../plugins/fontawesome-free/css/all.min.css">
    <link rel="stylesheet" href="../plugins/datatables-bs4/css/dataTables.bootstrap4.min.css">
    <link rel="stylesheet" href="../plugins/datatables-responsive/css/responsive.bootstrap4.min.css">
    <link rel="stylesheet" href="../plugins/datatables-buttons/css/buttons.bootstrap4.min.css">
    <link rel="stylesheet" href="../dist/css/adminlte.min.css">
    <style>
        /* Logo di header laporan */
        .print-header-logo {
            height: 80px;
            width: auto;
        }
        .report-header-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 10px 20px;
        }
        .report-header-title {
            flex: 1;
            text-align: center;
        }
        @media print {
            .no-print { display: none !important; }
            .content-wrapper {
                margin-left: 0 !important;
                margin-top: 0 !important;
            }
            body { background-color: #fff; }
            body::before {
                content: "";
                display: block;
                background-image: url('asset-admin/logo_uniska.png');
                background-repeat: no-repeat;
                background-position: center center;
                background-size: 50%;
                position: fixed;
                top: 0; left: 0; right: 0; bottom: 0;
                opacity: 0.10;
                z-index: 0;
                pointer-events: none;
            }
            .card { border: none !important; box-shadow: none !important; }
            .card-header {
                background-color: #fff !important;
                color: #000 !important;
                border-bottom: 2px solid #000 !important;
            }
            .card-body { position: relative; z-index: 1; }
            .text-info { color: #000 !important; }
            .print-header-logo { height: 70px !important; }
            table { font-size: 12px; }
        }
    </style>
</head>

<body class="hold-transition sidebar-mini">
    <div class="wrapper">

        <div class="no-print">
            <?php include "asset-admin/theme-header.php"; ?>
            <?php include "asset-admin/theme-sidebar.php"; ?>
        </div>

        <!-- Content Wrapper. Contains page content -->
        <div class="content-wrapper">
            <!-- Content Header (Page header) -->
            <section class="content-header no-print">
                <div class="container-fluid">
                    <div class="row mb-2">
                        <div class="col-sm-6">
                            <h1>Laporan Karyawan Berdasarkan Jabatan</h1>
                        </div>
                        <div class="col-sm-6">
                            <ol class="breadcrumb float-sm-right">
                                <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                                <li class="breadcrumb-item active">Laporan Jabatan</li>
                            </ol>
                        </div>
                    </div>
                </div><!-- /.container-fluid -->
            </section>

            <!-- Main content -->
            <section class="content">
                <div class="container-fluid">
                    <!-- Filter Card (no-print) -->
                    <div class="card card-primary no-print">
                        <div class="card-header">
                            <h3 class="card-title">Filter Laporan</h3>
                        </div>
                        <form action="" method="get">
                            <div class="card-body">
                                <div class="form-group row mb-0 align-items-center">
                                    <label for="jabatan_id" class="col-sm-2 col-form-label">Pilih Jabatan Kerja</label>
                                    <div class="col-sm-6">
                                        <select class="form-control" name="jabatan_id" id="jabatan_id" required>
                                            <option value="">-- Pilih Jabatan --</option>
                                            <?php while ($j = mysqli_fetch_assoc($list_jabatan)) { ?>
                                                <option value="<?php echo $j['id']; ?>" <?php echo ($j['id'] == $jabatan_id) ? 'selected' : ''; ?>><?php echo htmlspecialchars($j['nama_jabatan']); ?></option>
                                            <?php } ?>
                                        </select>
                                    </div>
                                    <div class="col-sm-4">
                                        <button type="submit" class="btn btn-primary mr-2"><i class="fas fa-filter mr-1"></i>Filter</button>
                                        <?php if ($jabatan_id > 0) { ?>
                                            <button type="button" class="btn btn-success" onclick="window.print();"><i class="fas fa-print mr-1"></i>Cetak Laporan</button>
                                        <?php } ?>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>

                    <!-- Report Table -->
                    <?php if ($jabatan_id > 0) { 
                        // Fetch selected job details
                        $q_j_det = mysqli_query($conn, "SELECT nama_jabatan, gaji_pokok, tunjangan_jabatan FROM jabatan WHERE id = $jabatan_id");
                        $j_det = mysqli_fetch_assoc($q_j_det);
                    ?>
                        <div class="card">
                            <div class="card-header py-3">
                                <div class="report-header-row">
                                    <img src="asset-admin/logo_uniska.png" class="print-header-logo" alt="Logo Uniska">
                                    <div class="report-header-title">
                                        <h3 class="font-weight-bold mb-1" style="font-size: 20px;">LAPORAN DATA KARYAWAN PER JABATAN</h3>
                                        <h5 class="text-info mb-1" style="font-size: 16px;">Jabatan: <?php echo htmlspecialchars($j_det['nama_jabatan']); ?></h5>
                                        <p class="text-muted mb-0" style="font-size: 12px;">
                                            FTI UNISKA MAB Banjarmasin &bull;
                                            Gaji Pokok: Rp <?php echo number_format($j_det['gaji_pokok'], 0, ',', '.'); ?> &bull;
                                            Tunjangan: Rp <?php echo number_format($j_det['tunjangan_jabatan'], 0, ',', '.'); ?><br>
                                            Tanggal Cetak: <?php echo date('d-m-Y'); ?>
                                        </p>
                                    </div>
                                    <img src="asset-admin/logo_uniska.png" class="print-header-logo" alt="Logo Uniska">
                                </div>
                            </div>
                            <div class="card-body">
                                <table class="table table-bordered table-striped">
                                    <thead>
                                        <tr>
                                            <th style="width: 8%;">No</th>
                                            <th>NIK</th>
                                            <th>Nama Karyawan</th>
                                            <th>No. Handphone</th>
                                            <th>Email</th>
                                            <th>Mulai Tugas Jabatan</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        $no = 1;
                                        // Query employees who are currently active in this job position
                                        $q_report = mysqli_query($conn, "SELECT k.*, kj.tanggal_mulai 
                                            FROM karyawan k 
                                            JOIN karyawan_jabatan kj ON k.id = kj.karyawan_id 
                                            WHERE kj.jabatan_id = $jabatan_id 
                                              AND kj.id = (SELECT id FROM karyawan_jabatan WHERE karyawan_id = k.id ORDER BY tanggal_mulai DESC LIMIT 1)
                                            ORDER BY k.nama ASC");
                                        
                                        if (mysqli_num_rows($q_report) === 0) {
                                            echo "<tr><td colspan='6' class='text-center py-4 text-muted'>Tidak ada data karyawan penempatan aktif di jabatan ini.</td></tr>";
                                        } else {
                                            while ($row = mysqli_fetch_assoc($q_report)) {
                                        ?>
                                                <tr>
                                                    <td><?php echo $no++; ?></td>
                                                    <td><?php echo htmlspecialchars($row['nik']); ?></td>
                                                    <td><?php echo htmlspecialchars($row['nama']); ?></td>
                                                    <td><?php echo htmlspecialchars($row['handphone']); ?></td>
                                                    <td><?php echo htmlspecialchars($row['email']); ?></td>
                                                    <td><?php echo date('d-m-Y', strtotime($row['tanggal_mulai'])); ?></td>
                                                </tr>
                                        <?php 
                                            } 
                                        }
                                        ?>
                                    </tbody>
                                </table>

                                <!-- Print signature block (only visible when printing or at bottom) -->
                                <div class="row mt-5 pt-4 text-center" style="position:relative;">
                                    <div class="col-6"></div>
                                    <div class="col-6">
                                        <p class="mb-5">Banjarmasin, <?php echo date('d-m-Y'); ?><br>Kepala Bagian Kepegawaian,</p>
                                        <br><br>
                                        <p class="font-weight-bold mb-0"><u>Administrasi FTI UNISKA</u></p>
                                        <p class="text-muted" style="font-size: 12px;">NIP. 198008082005011002</p>
                                    </div>
                                    <div style="position:absolute; bottom: 0; left: 20px; font-size: 12px; font-weight: bold; display:flex; align-items:center;">
                                        <img src="asset-admin/logo_uniska.png" alt="Logo Uniska" style="height: 35px; margin-right: 8px;">
                                        Sistem Informasi Laporan Data Penggajian
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php } else { ?>
                        <div class="alert alert-info text-center py-4">
                            <h5><i class="icon fas fa-info-circle"></i> Filter Data</h5>
                            Silakan pilih jabatan kerja pada form di atas terlebih dahulu untuk memuat laporan data karyawan.
                        </div>
                    <?php } ?>
                </div>
            </section>
        </div>

        <div class="no-print">
            <?php include "asset-admin/theme-footer.php"; ?>
        </div>

    </div>

    <!-- jQuery -->
    <script src="../plugins/jquery/jquery.min.js"></script>
    <!-- Bootstrap 4 -->
    <script src="../plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
    <!-- AdminLTE App -->
    <script src="../dist/js/adminlte.min.js"></script>
</body>

</html>
