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
$query = mysqli_query($conn, "SELECT g.*, k.nik, k.nama, k.handphone, k.email, k.tanggal_masuk 
    FROM gaji g 
    JOIN karyawan k ON g.karyawan_id = k.id 
    WHERE g.id = $id");

if (mysqli_num_rows($query) === 0) {
    header("Location: gaji.php");
    exit;
}

$data = mysqli_fetch_assoc($query);

// Fetch current active department (bagian)
$q_bagian = mysqli_query($conn, "SELECT b.nama_bagian 
    FROM karyawan_bagian kb 
    JOIN bagian b ON kb.bagian_id = b.id 
    WHERE kb.karyawan_id = {$data['karyawan_id']} 
    ORDER BY kb.tanggal_mulai DESC LIMIT 1");
$bagian_row = mysqli_fetch_assoc($q_bagian);
$nama_bagian = $bagian_row['nama_bagian'] ?? 'Belum ditentukan';

// Fetch current active job position (jabatan)
$q_jabatan = mysqli_query($conn, "SELECT j.nama_jabatan 
    FROM karyawan_jabatan kj 
    JOIN jabatan j ON kj.jabatan_id = j.id 
    WHERE kj.karyawan_id = {$data['karyawan_id']} 
    ORDER BY kj.tanggal_mulai DESC LIMIT 1");
$jabatan_row = mysqli_fetch_assoc($q_jabatan);
$nama_jabatan = $jabatan_row['nama_jabatan'] ?? 'Belum ditentukan';

// Month helper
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
    <title>Slip Gaji - <?php echo htmlspecialchars($data['nama']); ?> - <?php echo $data['bulan'] . '/' . $data['tahun']; ?></title>
    <!-- Google Font: Source Sans Pro -->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="../plugins/fontawesome-free/css/all.min.css">
    <!-- Theme style -->
    <link rel="stylesheet" href="../dist/css/adminlte.min.css">
    <style>
        /* Logo slip gaji */
        .slip-header-logo {
            height: 70px;
            width: auto;
        }
        @media print {
            .no-print { display: none !important; }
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
                opacity: 0.08;
                z-index: 0;
                pointer-events: none;
            }
            .invoice {
                border: none !important;
                margin: 0 !important;
                padding: 10px !important;
                position: relative;
                z-index: 1;
            }
            .slip-header-logo { height: 60px !important; }
        }
    </style>
</head>

<body class="hold-transition bg-light">
    <div class="container py-4">
        <div class="row mb-3 no-print">
            <div class="col-12 text-right">
                <button class="btn btn-primary mr-2" onclick="window.print();"><i class="fas fa-print mr-2"></i>Cetak Slip</button>
                <button class="btn btn-secondary" onclick="window.close();"><i class="fas fa-times mr-2"></i>Tutup</button>
            </div>
        </div>

        <div class="invoice p-5 mb-3 bg-white border rounded shadow-sm">
            <!-- title row -->
            <div class="row align-items-center border-bottom pb-3">
                <!-- Logo Kiri -->
                <div class="col-auto">
                    <img src="asset-admin/logo_uniska.png" class="slip-header-logo" alt="Logo Uniska">
                </div>
                <!-- Judul Tengah -->
                <div class="col text-center">
                    <h4 class="font-weight-bold mb-0">FAKULTAS TEKNOLOGI INFORMASI</h4>
                    <h5 class="mb-0">UNIVERSITAS ISLAM KALIMANTAN MAB</h5>
                    <p class="text-muted mb-0" style="font-size: 12px;">Banjarmasin, Kalimantan Selatan</p>
                    <p class="font-weight-bold mt-1 mb-0" style="font-size: 15px;">SLIP GAJI KARYAWAN</p>
                    <small class="text-muted">Periode: <strong><?php echo $bulan_array[$data['bulan']] . ' ' . $data['tahun']; ?></strong></small>
                </div>
                <!-- Logo Kanan -->
                <div class="col-auto">
                    <img src="asset-admin/logo_uniska.png" class="slip-header-logo" alt="Logo Uniska">
                </div>
            </div>
            
            <!-- info row -->
            <div class="row invoice-info mt-4">
                <div class="col-sm-6 invoice-col border-right">
                    <p class="text-primary mb-1"><strong>INFORMASI KARYAWAN</strong></p>
                    <table class="table table-sm table-borderless">
                        <tr>
                            <td style="width: 30%;"><strong>Nama</strong></td>
                            <td>: <?php echo htmlspecialchars($data['nama']); ?></td>
                        </tr>
                        <tr>
                            <td><strong>NIK</strong></td>
                            <td>: <?php echo htmlspecialchars($data['nik']); ?></td>
                        </tr>
                        <tr>
                            <td><strong>Jabatan</strong></td>
                            <td>: <span class="badge badge-info"><?php echo htmlspecialchars($nama_jabatan); ?></span></td>
                        </tr>
                        <tr>
                            <td><strong>Bagian</strong></td>
                            <td>: <?php echo htmlspecialchars($nama_bagian); ?></td>
                        </tr>
                    </table>
                </div>
                <!-- /.col -->
                <div class="col-sm-6 invoice-col pl-4">
                    <p class="text-primary mb-1"><strong>RINCIAN PENGIRIMAN</strong></p>
                    <table class="table table-sm table-borderless">
                        <tr>
                            <td style="width: 30%;"><strong>Email Karyawan</strong></td>
                            <td>: <?php echo htmlspecialchars($data['email']); ?></td>
                        </tr>
                        <tr>
                            <td><strong>No. HP</strong></td>
                            <td>: <?php echo htmlspecialchars($data['handphone']); ?></td>
                        </tr>
                        <tr>
                            <td><strong>Tanggal Gabung</strong></td>
                            <td>: <?php echo date('d-m-Y', strtotime($data['tanggal_masuk'])); ?></td>
                        </tr>
                        <tr>
                            <td><strong>No. Slip</strong></td>
                            <td>: #SLP-<?php echo str_pad($data['id'], 5, '0', STR_PAD_LEFT); ?></td>
                        </tr>
                    </table>
                </div>
                <!-- /.col -->
            </div>
            <!-- /.row -->

            <!-- Table row -->
            <div class="row mt-4">
                <div class="col-12 table-responsive">
                    <table class="table table-bordered table-striped">
                        <thead class="thead-dark">
                            <tr>
                                <th style="width: 10%;">No</th>
                                <th>Deskripsi Rincian Gaji</th>
                                <th class="text-right" style="width: 30%;">Jumlah (Rp)</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>1</td>
                                <td>Gaji Pokok (Sesuai Jabatan)</td>
                                <td class="text-right">Rp <?php echo number_format($data['gaji_pokok'], 0, ',', '.'); ?></td>
                            </tr>
                            <tr>
                                <td>2</td>
                                <td>Tunjangan Jabatan</td>
                                <td class="text-right">Rp <?php echo number_format($data['tunjangan'], 0, ',', '.'); ?></td>
                            </tr>
                            <tr class="text-danger">
                                <td>3</td>
                                <td>Potongan Gaji / Keterlambatan / Sanksi</td>
                                <td class="text-right">- Rp <?php echo number_format($data['potongan'], 0, ',', '.'); ?></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <!-- /.col -->
            </div>
            <!-- /.row -->

            <div class="row mt-3">
                <!-- accepted payments column -->
                <div class="col-6">
                    <p class="lead">Catatan Tambahan:</p>
                    <p class="text-muted well well-sm shadow-none" style="margin-top: 10px; font-size: 14px;">
                        Slip gaji ini merupakan bukti pembayaran resmi dari FTI UNISKA.
                        Harap simpan bukti slip gaji ini dengan baik untuk keperluan administrasi pribadi Anda.
                    </p>
                </div>
                <!-- /.col -->
                <div class="col-6">
                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <tr>
                                <th style="width:50%">Subtotal Penerimaan:</th>
                                <td class="text-right">Rp <?php echo number_format($data['gaji_pokok'] + $data['tunjangan'], 0, ',', '.'); ?></td>
                            </tr>
                            <tr>
                                <th class="text-danger">Total Potongan:</th>
                                <td class="text-right text-danger">- Rp <?php echo number_format($data['potongan'], 0, ',', '.'); ?></td>
                            </tr>
                            <tr class="bg-success text-white">
                                <th>Gaji Bersih Diterima (Net):</th>
                                <td class="text-right font-weight-bold" style="font-size: 18px;">Rp <?php echo number_format($data['gaji_bersih'], 0, ',', '.'); ?></td>
                            </tr>
                        </table>
                    </div>
                </div>
                <!-- /.col -->
            </div>
            <!-- /.row -->

            <!-- Signatures Row -->
            <div class="row mt-5 pt-3">
                <div class="col-6 text-center">
                    <p class="mb-5">Tanda Tangan Karyawan,</p>
                    <br>
                    <p class="font-weight-bold mb-0"><u><?php echo htmlspecialchars($data['nama']); ?></u></p>
                    <p class="text-muted" style="font-size: 12px;">NIK. <?php echo htmlspecialchars($data['nik']); ?></p>
                </div>
                <div class="col-6 text-center">
                    <p class="mb-5">Banjarmasin, <?php echo date('d-m-Y'); ?><br>Staf Keuangan & HRD,</p>
                    <br>
                    <p class="font-weight-bold mb-0"><u>Administrasi FTI UNISKA</u></p>
                    <p class="text-muted" style="font-size: 12px;">NIP. 198008082005011002</p>
                </div>
            </div>
        </div>
    </div>
</body>

</html>
