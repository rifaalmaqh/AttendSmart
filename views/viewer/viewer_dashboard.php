<?php
session_start();
include '../../app/config/koneksi.php';

if ($_SESSION['role'] != 'viewer') {
    header("Location: ../auth/index.html");
    exit;
}

$username = $_SESSION['username'];
$role = $_SESSION['role'];
$today = date('Y-m-d');

$kelas_filter = $_GET['kelas'] ?? '6';

$whereKelas = "";

if($kelas_filter != 'all'){
    $whereKelas = "AND siswa.id_kelas = '$kelas_filter'";
}

$nama_kelas = "Semua Kelas";

if($kelas_filter == '6'){
    $nama_kelas = "XII SIJA A";
}elseif($kelas_filter == '7'){
    $nama_kelas = "XII SIJA B";
}

$total_siswa = mysqli_fetch_assoc(mysqli_query($conn,"
    SELECT COUNT(*) as total
    FROM siswa
    WHERE 1
    ".($kelas_filter != 'all' ? "AND id_kelas='$kelas_filter'" : "")
))['total'];

$hadir = mysqli_fetch_assoc(mysqli_query($conn,"
    SELECT COUNT(*) as total
    FROM presensi
    JOIN siswa ON siswa.nis = presensi.nis_siswa
    WHERE DATE(waktu_absen)=CURDATE()
    AND status='Hadir'
    $whereKelas
"))['total'];

$terlambat = mysqli_fetch_assoc(mysqli_query($conn,"
    SELECT COUNT(*) as total
    FROM presensi
    JOIN siswa ON siswa.nis = presensi.nis_siswa
    WHERE DATE(waktu_absen)=CURDATE()
    AND status='Terlambat'
    $whereKelas
"))['total'];

$izin = mysqli_fetch_assoc(mysqli_query($conn,"
    SELECT COUNT(*) as total
    FROM presensi
    JOIN siswa ON siswa.nis = presensi.nis_siswa
    WHERE DATE(waktu_absen)=CURDATE()
    AND status='Izin'
    $whereKelas
"))['total'];

$sakit = mysqli_fetch_assoc(mysqli_query($conn,"
    SELECT COUNT(*) as total
    FROM presensi
    JOIN siswa ON siswa.nis = presensi.nis_siswa
    WHERE DATE(waktu_absen)=CURDATE()
    AND status='Sakit'
    $whereKelas
"))['total'];

$alpha = $total_siswa - ($hadir + $terlambat + $izin + $sakit);

if($alpha < 0){
    $alpha = 0;
}

$persentase = ($total_siswa > 0)
? round((($hadir + $terlambat) / $total_siswa) * 100)
: 0;

?>

<!DOCTYPE html>
<html lang="id">
<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Dashboard viewer</title>

    <link rel="stylesheet" href="../layout/sidebar.css">
    <link rel="stylesheet" href="viewer_dashboard.css">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

    <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>

</head>
<body>

<?php include '../layout/sidebar_viewer.php'; ?>

<div class="main-content">

<?php include '../layout/header_guru.php'; ?>

<div class="content">

    <!-- HEADER -->
    <div class="top-dashboard">

        <div class="page-header">
            <h2>Halo, <?= $username ?></h2>
            <p>Monitoring kehadiran siswa <?= $nama_kelas ?></p>
        </div>

        <form method="GET">

            <select name="kelas" class="kelas-dropdown" onchange="this.form.submit()">
                <option value="6" <?= $kelas_filter == '6' ? 'selected' : '' ?>>
                    XII SIJA A
                </option>

                <option value="7" <?= $kelas_filter == '7' ? 'selected' : '' ?>>
                    XII SIJA B
                </option>

                <option value="all" <?= $kelas_filter == 'all' ? 'selected' : '' ?>>
                    Semua Kelas
                </option>
            </select>

        </form>

    </div>

    <!-- CARD -->
    <div class="card-grid">

        <!-- STATUS -->
        <div class="card status-card">

            <div class="status-box alpha-box">
                <i class="bi bi-x-circle-fill"></i>

                <div>
                    <p>Alfa</p>
                    <h3><?= $alpha ?></h3>
                </div>
            </div>

            <div class="status-box izin-box">
                <i class="bi bi-envelope-check-fill"></i>

                <div>
                    <p>Izin</p>
                    <h3><?= $izin ?></h3>
                </div>
            </div>

            <div class="status-box sakit-box">
                <i class="bi bi-heart-pulse-fill"></i>

                <div>
                    <p>Sakit</p>
                    <h3><?= $sakit ?></h3>
                </div>
            </div>

        </div>

        <!-- TOTAL SISWA -->
        <div class="card siswa">
            <i class="bi bi-people-fill"></i>

            <div class="card-info">
                <p>Total Siswa</p>
                <h3><?= $total_siswa ?></h3>
            </div>
        </div>

        <!-- KEHADIRAN -->
        <div class="card hadir">
            <i class="bi bi-clipboard2-check-fill"></i>

            <div class="card-info">
                <p>Kehadiran</p>
                <h3><?= $persentase ?>%</h3>
            </div>
        </div>

        <!-- TERLAMBAT -->
        <div class="card telat">
            <i class="bi bi-alarm-fill"></i>

            <div class="card-info">
                <p>Terlambat</p>
                <h3><?= $terlambat ?></h3>
            </div>
        </div>

    </div>

    <!-- GRID -->
    <div class="grid-2">

        <!-- CHART -->
        <div class="box">

            <div class="chart-header">
                <h4>Status Kehadiran</h4>
            </div>

            <div id="chart"></div>

        </div>

        <!-- LIVE SCAN -->
        <div class="box">

            <div class="live-header">

                <h4>Live Scan RFID</h4>

                <div class="live-indicator">
                    <span></span>
                    Realtime
                </div>

            </div>

            <div class="table-container">

                <table class="scan-table">

                    <thead>
                        <tr>
                            <th>Nama</th>
                            <th>Kelas</th>
                            <th>Waktu</th>
                        </tr>
                    </thead>

                    <tbody id="liveScan">
                        <tr>
                            <td colspan="4" class="empty">
                                Memuat data scan...
                            </td>
                        </tr>
                    </tbody>

                </table>

            </div>

        </div>

    </div>

</div>
</div>

<script>

var options = {

    series: [
        <?= $hadir ?>,
        <?= $terlambat ?>,
        <?= $alpha ?>,
        <?= $izin ?>,
        <?= $sakit ?>
    ],

    chart: {
        type: 'donut',
        height: 340
    },

    labels: [
        'Hadir',
        'Terlambat',
        'Alfa',
        'Izin',
        'Sakit'
    ],

    colors: [
        '#4ade80',
        '#facc15',
        '#fb7185',
        '#60a5fa',
        '#a78bfa'
    ],

    legend: {
        position: 'bottom'
    },

    dataLabels: {
        enabled: false
    },

    stroke:{
        width:0
    },
        plotOptions: {
            pie: {
                donut: {
                    size:'72%',
                    labels: {
                        show:true,
                        name:{
                            show:true,
                            fontSize:'16px',
                            color:'#64748b'
                        },

                        value:{
                            show:true,
                            fontSize:'30px',
                            fontWeight:700,
                            color:'#1e293b',
                            formatter:function(val){
                                return val;
                            }
                        },

                        total:{
                            show:true,
                            label:'Kehadiran',
                            color:'#64748b',

                            formatter:function(){

                                return '<?= $persentase ?>%';
                            }
                        }
                    }
                }
            }
}

};

var chart = new ApexCharts(
    document.querySelector("#chart"),
    options
);

chart.render();

// =======================
// LIVE SCAN
// =======================
function loadScan(){

    fetch('fetch_recent.php?kelas=<?= $kelas_filter ?>')
    .then(res => res.text())
    .then(data => {

        document.getElementById('liveScan').innerHTML = data;

    });
}

loadScan();

setInterval(loadScan, 3000);

</script>

<script src="../layout/sidebar.js"></script>

</body>
</html>