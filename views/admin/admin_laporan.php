<?php
session_start();
include '../../app/config/koneksi.php';

if (!isset($_SESSION['id_user'])) {
    header("Location: ../auth/login.html");
    exit;
}

$username = $_SESSION['username'];
$role = $_SESSION['role'];
?>

<!DOCTYPE html>
<html>
<head>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Laporan Presensi</title>

<link rel="stylesheet" href="../layout/sidebar.css">
<link rel="stylesheet" href="admin_laporan.css">

</head>

<body>

<div class="wrapper">

<?php include '../layout/sidebar.php'; ?>

<div class="main-content">

<?php include '../layout/header.php'; ?>

<div class="content">

<div class="header-page">
    <h2>Rekap Laporan Siswa SIJA</h2>
    <p>Pilih kelas untuk melihat data siswa</p>
</div>
          <div class="kelas-container">
            <a class="kelas-card" onclick="openModal('XII SIJA A',6)">
            <h3>XII SIJA A</h3>
            <p>ID Kelas: 6</p>
            </a>
            <a href="admin_mapel_b.php" class="kelas-card" onclick="openModal('XII SIJA B',7)">
            <h3>XII SIJA B</h3>
            <p>ID Kelas: 7</p>
            </a>
</div>

</div>

</div>
</div>
</div>

<!-- MODAL -->

<div id="modalLaporan" class="modal">

<div class="modal-content">

<h3>Generate Laporan</h3>

<form action="admin_laporan_hasil.php" method="POST">

<input type="hidden" name="kelas_id" id="kelas_id">
<input type="hidden" name="kelas_nama" id="kelas_nama">

<div class="form-group">
<label>Nama Admin</label>
<input type="text" name="nama_admin" required>
</div>

<div class="form-group">
<label>Dari Tanggal</label>
<input type="date" name="tgl_awal" required>
</div>

<div class="form-group">
<label>Sampai Tanggal</label>
<input type="date" name="tgl_akhir" required>
</div>

<div class="modal-action">

<button type="submit" class="btn-generate">
Generate
</button>

<button type="button" onclick="closeModal()" class="btn-cancel">
Batal
</button>

</div>

</form>

</div>
</div>

<script src="../layout/sidebar.js"></script>

<script>

function openModal(nama,id){

document.getElementById("modalLaporan").style.display="flex";

document.getElementById("kelas_id").value=id;
document.getElementById("kelas_nama").value=nama;

}

function closeModal(){
document.getElementById("modalLaporan").style.display="none";
}

</script>

</body>
</html>