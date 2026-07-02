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
    $bulan = mysqli_real_escape_string($conn, $_POST['bulan']);
    $tahun = mysqli_real_escape_string($conn, $_POST['tahun']);
    $potongan = intval($_POST['potongan']);

    // Check if payroll has already been generated for this employee for this month/year
    $check_payroll = mysqli_query($conn, "SELECT id FROM gaji WHERE karyawan_id = $karyawan_id AND bulan = '$bulan' AND tahun = '$tahun'");
    
    if (mysqli_num_rows($check_payroll) > 0) {
        $error_msg = "Data gaji untuk karyawan ini pada bulan $bulan tahun $tahun sudah pernah dibuat!";
    } else {
        // Fetch active job salary details for this employee
        $query_salary = mysqli_query($conn, "SELECT j.gaji_pokok, j.tunjangan_jabatan 
            FROM karyawan_jabatan kj 
            JOIN jabatan j ON kj.jabatan_id = j.id 
            WHERE kj.karyawan_id = $karyawan_id 
            ORDER BY kj.tanggal_mulai DESC LIMIT 1");

        if (mysqli_num_rows($query_salary) > 0) {
            $salary = mysqli_fetch_assoc($query_salary);
            $gaji_pokok = $salary['gaji_pokok'];
            $tunjangan = $salary['tunjangan_jabatan'];
            $gaji_bersih = ($gaji_pokok + $tunjangan) - $potongan;

            $insert = mysqli_query($conn, "INSERT INTO gaji (karyawan_id, bulan, tahun, gaji_pokok, tunjangan, potongan, gaji_bersih) 
                VALUES ($karyawan_id, '$bulan', '$tahun', $gaji_pokok, $tunjangan, $potongan, $gaji_bersih)");
            
            if ($insert) {
                header("Location: gaji.php");
                exit;
            } else {
                $error_msg = "Gagal memproses penggajian: " . mysqli_error($conn);
            }
        } else {
            $error_msg = "Karyawan terpilih belum memiliki riwayat jabatan yang aktif. Silakan tambahkan riwayat jabatan terlebih dahulu!";
        }
    }
}

// Fetch all employees
$list_karyawan = mysqli_query($conn, "SELECT id, nik, nama FROM karyawan ORDER BY nama ASC");

// Fetch active salaries mapping to JS
$salaries_map = [];
$q_sal = mysqli_query($conn, "SELECT k.id, j.gaji_pokok, j.tunjangan_jabatan 
    FROM karyawan k 
    JOIN karyawan_jabatan kj ON k.id = kj.karyawan_id 
    JOIN jabatan j ON kj.jabatan_id = j.id 
    WHERE kj.id = (SELECT id FROM karyawan_jabatan WHERE karyawan_id = k.id ORDER BY tanggal_mulai DESC LIMIT 1)");
while ($s = mysqli_fetch_assoc($q_sal)) {
    $salaries_map[$s['id']] = [
        'gapok' => intval($s['gaji_pokok']),
        'tunjangan' => intval($s['tunjangan_jabatan'])
    ];
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Tambah Data Gaji | PRAKTIKUM FTI UNISKA</title>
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
                            <h1>Tambah Data Gaji Karyawan</h1>
                        </div>
                        <div class="col-sm-6">
                            <ol class="breadcrumb float-sm-right">
                                <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                                <li class="breadcrumb-item"><a href="gaji.php">Gaji</a></li>
                                <li class="breadcrumb-item active">Tambah</li>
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
                            <div class="card card-primary">
                                <div class="card-header">
                                    <h3 class="card-title">Form Input Gaji Karyawan</h3>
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

                                        <h5 class="text-primary mb-3">Parameter Penggajian</h5>
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="karyawan_id">Pilih Karyawan</label>
                                                    <select class="form-control" name="karyawan_id" id="karyawan_id" onchange="updateSalaryFields()" required>
                                                        <option value="">-- Pilih Karyawan --</option>
                                                        <?php while ($k = mysqli_fetch_assoc($list_karyawan)) { ?>
                                                            <option value="<?php echo $k['id']; ?>"><?php echo htmlspecialchars($k['nama'] . ' (' . $k['nik'] . ')'); ?></option>
                                                        <?php } ?>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="form-group">
                                                    <label for="bulan">Bulan</label>
                                                    <select class="form-control" name="bulan" id="bulan" required>
                                                        <?php
                                                        $bulan_array = [
                                                            "01" => "Januari", "02" => "Februari", "03" => "Maret", "04" => "April",
                                                            "05" => "Mei", "06" => "Juni", "07" => "Juli", "08" => "Agustus",
                                                            "09" => "September", "10" => "Oktober", "11" => "November", "12" => "Desember"
                                                        ];
                                                        $curr_m = date('m');
                                                        foreach ($bulan_array as $k => $v) {
                                                            echo "<option value='$k' " . ($k == $curr_m ? 'selected' : '') . ">$v</option>";
                                                        }
                                                        ?>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="form-group">
                                                    <label for="tahun">Tahun</label>
                                                    <select class="form-control" name="tahun" id="tahun" required>
                                                        <?php
                                                        $curr_y = date('Y');
                                                        for ($y = $curr_y - 3; $y <= $curr_y + 1; $y++) {
                                                            echo "<option value='$y' " . ($y == $curr_y ? 'selected' : '') . ">$y</option>";
                                                        }
                                                        ?>
                                                    </select>
                                                </div>
                                            </div>
                                        </div>

                                        <hr>
                                        <h5 class="text-primary mb-3">Detail Rincian Gaji</h5>

                                        <div class="alert alert-warning d-none" id="noSalaryWarning">
                                            Karyawan ini belum memiliki riwayat jabatan yang aktif di database! Silakan daftarkan penempatannya terlebih dahulu.
                                        </div>

                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="gaji_pokok_disp">Gaji Pokok (Rp)</label>
                                                    <input type="text" class="form-control" id="gaji_pokok_disp" readonly value="0">
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="tunjangan_disp">Tunjangan Jabatan (Rp)</label>
                                                    <input type="text" class="form-control" id="tunjangan_disp" readonly value="0">
                                                </div>
                                            </div>
                                        </div>

                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="potongan">Potongan Lainnya (Rp)</label>
                                                    <input type="number" class="form-control" id="potongan" name="potongan" value="0" min="0" onkeyup="calculateNetSalary()" onchange="calculateNetSalary()">
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="gaji_bersih_disp">Gaji Bersih Diterima (Rp)</label>
                                                    <input type="text" class="form-control font-weight-bold" id="gaji_bersih_disp" readonly value="0" style="background-color: #e9ecef;">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="card-footer">
                                        <button type="submit" name="submit" class="btn btn-primary" id="btnSimpan" disabled>Simpan Gaji</button>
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
        // Map salaries details generated in PHP
        const salariesMap = <?php echo json_encode($salaries_map); ?>;

        function formatRupiah(number) {
            return new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', minimumFractionDigits: 0 }).format(number);
        }

        function updateSalaryFields() {
            const kid = document.getElementById('karyawan_id').value;
            const gapokDisp = document.getElementById('gaji_pokok_disp');
            const tunjDisp = document.getElementById('tunjangan_disp');
            const btnSimpan = document.getElementById('btnSimpan');
            const warning = document.getElementById('noSalaryWarning');

            if (kid && salariesMap[kid]) {
                const data = salariesMap[kid];
                gapokDisp.value = formatRupiah(data.gapok);
                tunjDisp.value = formatRupiah(data.tunjangan);
                
                warning.classList.add('d-none');
                btnSimpan.removeAttribute('disabled');
                
                calculateNetSalary();
            } else {
                gapokDisp.value = "Rp 0";
                tunjDisp.value = "Rp 0";
                document.getElementById('gaji_bersih_disp').value = "Rp 0";
                btnSimpan.setAttribute('disabled', 'disabled');
                
                if (kid) {
                    warning.classList.remove('d-none');
                } else {
                    warning.classList.add('d-none');
                }
            }
        }

        function calculateNetSalary() {
            const kid = document.getElementById('karyawan_id').value;
            const potongan = parseInt(document.getElementById('potongan').value) || 0;
            const netDisp = document.getElementById('gaji_bersih_disp');

            if (kid && salariesMap[kid]) {
                const data = salariesMap[kid];
                const net = (data.gapok + data.tunjangan) - potongan;
                netDisp.value = formatRupiah(net);
            } else {
                netDisp.value = "Rp 0";
            }
        }
    </script>
</body>

</html>
