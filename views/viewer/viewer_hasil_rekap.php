<?php
session_start();
include '../../app/config/koneksi.php';

if (!isset($_SESSION['id_user'])) {
    header("Location: ../auth/login.html");
    exit;
}

/* FIX ERROR HEADER */
$username = $_SESSION['username'];
$role = $_SESSION['role'];

$kelas_id = $_POST['kelas_id'];
$kelas_nama = $_POST['kelas_nama'];
$tgl_awal = $_POST['tgl_awal'];
$tgl_akhir = $_POST['tgl_akhir'];

$siswa = $conn->query("SELECT * FROM siswa WHERE id_kelas=$kelas_id ORDER BY nama_siswa");

/* RANGE TANGGAL */
$periode = new DatePeriod(
    new DateTime($tgl_awal),
    new DateInterval('P1D'),
    (new DateTime($tgl_akhir))->modify('+1 day')
);

$tanggal_list = [];
foreach ($periode as $tgl) {
    $tanggal_list[] = $tgl->format("Y-m-d");
}
?>

<!DOCTYPE html>
<html>
<head>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Hasil Laporan</title>

<link rel="stylesheet" href="../layout/sidebar.css">
<link rel="stylesheet" href="viewer_rekap.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

</head>

<body>

<div class="wrapper">

<?php include '../layout/sidebar_viewer.php'; ?>

<div class="main-content">

<?php include '../layout/header_guru.php'; ?>

<div class="content">

<h2 class="judul-laporan">
<?= $kelas_nama ?> | <?= date("d M Y", strtotime($tgl_awal)) ?> - <?= date("d M Y", strtotime($tgl_akhir)) ?>
</h2>

<a href="viewer_rekap.php" class="btn-batal">← Kembali</a>

<div class="table-container">

<table>

<thead>
<tr>
<th class="sticky-col header-nama">Nama Siswa</th>

<?php foreach($tanggal_list as $tgl): ?>
<th><?= date("d", strtotime($tgl)) ?></th>
<?php endforeach; ?>

<th>H</th>
<th>T</th>
<th>A</th>
<th>Aksi</th>
</tr>
</thead>

<tbody>


<?php while($s = $siswa->fetch_assoc()): 
    $hadir=0; $telat=0; $alpha=0;
?>
<tr>
    <td class="sticky-col nama"><?= $s['nama_siswa'] ?></td>
    <?php foreach($tanggal_list as $tgl):
        $q = $conn->query("
            SELECT waktu_absen FROM presensi
            WHERE nis_siswa='{$s['nis']}'
            AND DATE(waktu_absen)='$tgl'
        ");
        if($q->num_rows > 0){
            $p = $q->fetch_assoc();
            if($p['waktu_absen'] <= "$tgl 06:45:00"){
                echo "<td><span class='badge hadir'>H</span></td>";
                $hadir++;
            } else {
                echo "<td><span class='badge telat'>T</span></td>";
                $telat++;
            }
        } else {
            echo "<td><span class='badge alpha'>A</span></td>";
            $alpha++;
        }
    ?>
    <?php endforeach; ?>
    <td><?= $hadir ?></td>
    <td><?= $telat ?></td>
    <td><?= $alpha ?></td>
    <td>
        <button class="btn-edit">
            <i class="bi bi-pencil"></i>
        </button>
    </td>
</tr>
<?php endwhile; ?>
</tbody>
</table>

</div>

</div>
</div>
</div>

<script src="../layout/sidebar.js"></script>

</body>
</html>