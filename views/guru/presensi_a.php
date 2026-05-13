<?php
session_start();
include '../../app/config/koneksi.php';

if (!isset($_SESSION['id_user']) || $_SESSION['role'] != 'guru') {
    header("Location: ../auth/login.html");
    exit;
}

$username = $_SESSION['username'];
$role     = $_SESSION['role'];

$id_kelas = 6;
$tanggal  = date('Y-m-d');

if(isset($_POST['validasi'])){

    $nis         = mysqli_real_escape_string($conn,$_POST['nis']);
    $status      = mysqli_real_escape_string($conn,$_POST['status']);
    $keterangan  = mysqli_real_escape_string($conn,$_POST['keterangan']);

    $cek = mysqli_query($conn,"
        SELECT *
        FROM presensi
        WHERE nis_siswa='$nis'
        AND DATE(waktu_absen)=CURDATE()
        ORDER BY id_presensi DESC
        LIMIT 1
    ");

    if(mysqli_num_rows($cek) > 0){

        $data = mysqli_fetch_assoc($cek);

        mysqli_query($conn,"
            UPDATE presensi
            SET
                status='$status',
                keterangan='$keterangan'
            WHERE id_presensi='".$data['id_presensi']."'
        ");

    } else {

        mysqli_query($conn,"
            INSERT INTO presensi(
                nis_siswa,
                id_jadwal,
                status,
                keterangan
            ) VALUES(
                '$nis',
                NULL,
                '$status',
                '$keterangan'
            )
        ");
    }

    header("Location: presensi_a.php");
    exit;
}

$query = mysqli_query($conn,"
    SELECT
        siswa.nis,
        siswa.nisn,
        siswa.nama_siswa,
        siswa.jenis_kelamin,

        p.status,
        p.keterangan,
        p.waktu_absen

    FROM siswa

    LEFT JOIN (

        SELECT p1.*
        FROM presensi p1

        INNER JOIN (
            SELECT
                nis_siswa,
                MAX(id_presensi) as last_id
            FROM presensi
            WHERE DATE(waktu_absen)=CURDATE()
            GROUP BY nis_siswa
        ) latest

        ON p1.id_presensi = latest.last_id

    ) p

    ON siswa.nis = p.nis_siswa

    WHERE siswa.id_kelas='$id_kelas'

    ORDER BY siswa.nama_siswa ASC
");
?>

<!DOCTYPE html>
<html lang="id">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Presensi XII SIJA A</title>

<link rel="stylesheet" href="../layout/sidebar.css">
<link rel="stylesheet" href="presensi.css">

<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

</head>
<body>

<div class="wrapper">

<?php include '../layout/sidebar_guru.php'; ?>

<div class="main-content">

<?php include '../layout/header_guru.php'; ?>

<div class="content">

<div class="page-header">

<div>
<h2>Presensi Hari Ini - XII SIJA A</h2>
<p>Monitoring dan validasi kehadiran siswa</p>
</div>

</div>

<div class="table-wrapper">

<div class="table-container">

<table class="presensi-table">

<thead>
<tr>
<th>No</th>
<th>NIS</th>
<th>NISN</th>
<th>Nama</th>
<th>P/L</th>
<th>Status</th>
<th>Jam</th>
<th>Aksi</th>
</tr>
</thead>

<tbody>

<?php
$no = 1;

while($row = mysqli_fetch_assoc($query)){

$status = $row['status'];
$jam    = $row['waktu_absen'];

if(!$status){

    $status = 'Belum Absen';
}

?>

<tr>

<td><?= $no++; ?></td>

<td><?= $row['nis']; ?></td>

<td><?= $row['nisn']; ?></td>

<td class="nama">
<?= $row['nama_siswa']; ?>
</td>

<td><?= $row['jenis_kelamin']; ?></td>

<td>

<?php if($status == 'Hadir'){ ?>

<span class="badge hadir">
<i class="bi bi-check-circle-fill"></i>
Hadir
</span>

<?php } elseif($status == 'Terlambat'){ ?>

<span class="badge telat">
<i class="bi bi-alarm-fill"></i>
Terlambat
</span>

<?php } elseif($status == 'Izin'){ ?>

<span class="badge izin">
<i class="bi bi-envelope-check-fill"></i>
Izin
</span>

<?php } elseif($status == 'Sakit'){ ?>

<span class="badge sakit">
<i class="bi bi-heart-pulse-fill"></i>
Sakit
</span>

<?php } elseif($status == 'Alfa'){ ?>

<span class="badge alpha">
<i class="bi bi-x-circle-fill"></i>
Alfa
</span>

<?php } else { ?>

<span class="badge belum">
<i class="bi bi-clock-fill"></i>
Belum Absen
</span>

<?php } ?>

</td>

<td>
<?= $jam ? date('H:i', strtotime($jam)) : '-' ?>
</td>

<td>

<button
class="btn-validasi"

onclick="openModal(
'<?= $row['nis']; ?>',
'<?= $row['nama_siswa']; ?>'
)">
<i class="bi bi-pencil-square"></i>
Validasi
</button>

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

<div class="modal" id="modalValidasi">

<div class="modal-content">

<div class="modal-header">

<div>
<h3>Validasi Kehadiran</h3>
<p id="namaSiswa"></p>
</div>

<button onclick="closeModal()">
<i class="bi bi-x-lg"></i>
</button>

</div>

<form method="POST">

<input type="hidden" name="nis" id="nisSiswa">

<div class="form-group">

<label>Status Kehadiran</label>

<select name="status" required>
<option value="">-- Pilih Status --</option>
<option value="Hadir">Hadir Manual</option>
<option value="Izin">Izin</option>
<option value="Sakit">Sakit</option>
<option value="Alfa">Alfa</option>
</select>

</div>

<div class="form-group">

<label>Keterangan</label>

<textarea
name="keterangan"
placeholder="Tambahkan keterangan..."></textarea>

</div>

<button
type="submit"
name="validasi"
class="btn-simpan">

Simpan Validasi

</button>

</form>

</div>
</div>

<script>

function openModal(nis,nama){

document.getElementById('modalValidasi').style.display='flex';

document.getElementById('nisSiswa').value=nis;

document.getElementById('namaSiswa').innerHTML=nama;
}

function closeModal(){

document.getElementById('modalValidasi').style.display='none';
}

</script>

<script src="../layout/sidebar.js"></script>

</body>
</html>

