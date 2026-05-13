<?php
session_start();
include '../../app/config/koneksi.php';

if (!isset($_SESSION['id_user'])) {
    header("Location: ../auth/login.html");
    exit;
}

$username = $_SESSION['username'];
$role = $_SESSION['role'];

$kelas_id = $_POST['kelas_id'];
$kelas_nama = $_POST['kelas_nama'];
$tgl_awal = $_POST['tgl_awal'];
$tgl_akhir = $_POST['tgl_akhir'];

/* ================= UPDATE STATUS ================= */

if(isset($_POST['update_status'])){

    $nis = $_POST['nis'];
    $tanggal = $_POST['tanggal'];
    $status = $_POST['status'];

    $cek = $conn->query("
    SELECT * FROM presensi
    WHERE nis_siswa='$nis'
    AND DATE(waktu_absen)='$tanggal'
    ");

    if($cek->num_rows > 0){

        $conn->query("
        UPDATE presensi
        SET status='$status'
        WHERE nis_siswa='$nis'
        AND DATE(waktu_absen)='$tanggal'
        ");

    }else{

        $conn->query("
        INSERT INTO presensi
        (nis_siswa,status,waktu_absen)
        VALUES
        ('$nis','$status','$tanggal 06:30:00')
        ");
    }

    echo "
    <script>
    alert('Status presensi berhasil diperbarui!');
    </script>
    ";
}

$siswa = $conn->query("
SELECT * FROM siswa
WHERE id_kelas='$kelas_id'
ORDER BY nama_siswa ASC
");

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

<link rel="stylesheet"
href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

</head>

<body>

<div class="wrapper">

<?php include '../layout/sidebar_viewer.php'; ?>

<div class="main-content">

<?php include '../layout/header_guru.php'; ?>

<div class="content">

<div class="top-header">

<h2 class="judul-laporan">
<?= $kelas_nama ?>
</h2>

<p>
<?= date("d M Y", strtotime($tgl_awal)) ?>
-
<?= date("d M Y", strtotime($tgl_akhir)) ?>
</p>

</div>

<div class="action-top">

<form action="export_excel.php" method="POST">
    <input type="hidden" name="kelas_id" value="<?= $kelas_id ?>">
    <input type="hidden" name="kelas_nama" value="<?= $kelas_nama ?>">
    <input type="hidden" name="tgl_awal" value="<?= $tgl_awal ?>">
    <input type="hidden" name="tgl_akhir" value="<?= $tgl_akhir ?>">

    <button type="submit" class="btn-export excel">
        <i class="bi bi-file-earmark-excel"></i>
        Export Excel
    </button>
</form>

<form action="export_pdf.php" method="POST">
    <input type="hidden" name="kelas_id" value="<?= $kelas_id ?>">
    <input type="hidden" name="kelas_nama" value="<?= $kelas_nama ?>">
    <input type="hidden" name="tgl_awal" value="<?= $tgl_awal ?>">
    <input type="hidden" name="tgl_akhir" value="<?= $tgl_akhir ?>">

    <button type="submit" class="btn-export pdf">
        <i class="bi bi-file-earmark-pdf"></i>
        Export PDF
    </button>
</form>

</div>

<div class="table-container">

<table>

<thead>

<tr>

<th>Nama Siswa</th>

<?php foreach($tanggal_list as $tgl): ?>
<th><?= date("d", strtotime($tgl)) ?></th>
<?php endforeach; ?>

<th class="col-h">H</th>
<th class="col-t">T</th>
<th class="col-a">A</th>
<th class="col-i">I</th>
<th class="col-s">S</th>

<th class="col-aksi">Aksi</th>

</tr>

</thead>

<tbody>

<?php while($s = $siswa->fetch_assoc()): 

$hadir = 0;
$telat = 0;
$alpha = 0;
$izin = 0;
$sakit = 0;

?>

<tr>

<td class="nama">
<?= $s['nama_siswa']; ?>
</td>

<?php foreach($tanggal_list as $tgl):

$q = $conn->query("
SELECT status,waktu_absen
FROM presensi
WHERE nis_siswa='{$s['nis']}'
AND DATE(waktu_absen)='$tgl'
");

$status_badge = "A";
$class = "alpha";

if($q->num_rows > 0){

$p = $q->fetch_assoc();

$status = $p['status'];

if($status == "Hadir"){

    if($p['waktu_absen'] <= "$tgl 06:45:00"){

        $status_badge = "H";
        $class = "hadir";
        $hadir++;

    }else{

        $status_badge = "T";
        $class = "terlambat";
        $telat++;

    }

}elseif($status == "Izin"){

    $status_badge = "I";
    $class = "izin";
    $izin++;

}elseif($status == "Sakit"){

    $status_badge = "S";
    $class = "sakit";
    $sakit++;

}else{

    $status_badge = "A";
    $class = "alpha";
    $alpha++;
}

}else{

$alpha++;
}

?>

<td>

<span class="badge <?= $class ?>">
<?= $status_badge ?>
</span>

</td>

<?php endforeach; ?>

<td class="rekap-h"><?= $hadir ?></td>
<td class="rekap-t"><?= $telat ?></td>
<td class="rekap-a"><?= $alpha ?></td>
<td class="rekap-i"><?= $izin ?></td>
<td class="rekap-s"><?= $sakit ?></td>

<td>

<button class="btn-edit"
onclick="openModal(
'<?= $s['nis'] ?>'
)">
<i class="bi bi-pencil-square"></i>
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

<!-- MODAL EDIT -->

<div class="modal" id="modalEdit">

<div class="modal-content">

<h3>Edit Status Presensi</h3>

<form method="POST">

<input type="hidden" name="kelas_id" value="<?= $kelas_id ?>">
<input type="hidden" name="kelas_nama" value="<?= $kelas_nama ?>">
<input type="hidden" name="tgl_awal" value="<?= $tgl_awal ?>">
<input type="hidden" name="tgl_akhir" value="<?= $tgl_akhir ?>">

<input type="hidden" name="nis" id="edit_nis">

<label>Tanggal</label>
<input type="date" name="tanggal" required>

<label>Status</label>

<select name="status" required>

<option value="Hadir">Hadir</option>
<option value="Izin">Izin</option>
<option value="Sakit">Sakit</option>
<option value="Alpha">Alpha</option>

</select>

<button type="submit"
name="update_status"
class="btn-simpan">
Update
</button>

<button type="button"
onclick="closeModal()"
class="btn-batal">
Batal
</button>

</form>

</div>

</div>

<script>

function openModal(nis){

document.getElementById("modalEdit").style.display = "flex";
document.getElementById("edit_nis").value = nis;

}

function closeModal(){

document.getElementById("modalEdit").style.display = "none";

}

</script>

<script src="../layout/sidebar.js"></script>

</body>
</html>