<?php
session_start();
include '../../app/config/koneksi.php';

if (!isset($_SESSION['id_user'])) {
    header("Location: ../auth/login.html");
    exit;
}

$username = $_SESSION['username'];
$role     = $_SESSION['role'];

// DATA SISWA
$siswa = mysqli_query($conn, "
    SELECT 
        siswa.nis,
        siswa.nisn,
        siswa.nama_siswa,
        siswa.id_kelas,
        rfid_card.uid_rfid
    FROM siswa
    LEFT JOIN rfid_card ON siswa.nis = rfid_card.nis_siswa
    WHERE siswa.id_kelas = '6'
");

// RFID kosong
$rfid = mysqli_query($conn, "
    SELECT * FROM rfid_card 
    WHERE nis_siswa IS NULL
");
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta charset="UTF-8">
<title>Data Siswa 12 SIJA A</title>

<link rel="stylesheet" href="../layout/sidebar.css">
<link rel="stylesheet" href="siswa_ab.css">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
</head>

<body>

<?php include '../layout/sidebar.php'; ?>

<div class="main-content">

<?php include '../layout/header.php'; ?>

<div class="content">

<h2>Data Siswa 12 SIJA A</h2>

<?php if(isset($_GET['success'])){ ?>
<div class="alert success">
Data berhasil <?= $_GET['success']; ?>
</div>
<?php } ?>

<button class="btn-tambah" onclick="openTambah()">
<i class="bi bi-plus-circle"></i> Tambah Siswa
</button>

<!-- TABLE -->
<div class="table-container">

<table>

<tr>
<th>No</th>
<th>Nama</th>
<th>NIS</th>
<th>NISN</th>
<th>Kelas</th>
<th>UID RFID</th>
<th>Aksi</th>
</tr>

<?php
$no = 1;
while($row = mysqli_fetch_assoc($siswa)){
?>

<tr>

<td><?= $no++; ?></td>

<td class="nama">
    <?= $row['nama_siswa']; ?>
</td>

<td><?= $row['nis']; ?></td>
<td><?= $row['nisn']; ?></td>
<td>12 SIJA A</td>

<td>
    <?= $row['uid_rfid'] ? $row['uid_rfid'] : '<span style="color:#ef4444;">Belum</span>'; ?>
</td>

<td>

<!-- EDIT -->
<button class="edit" onclick="openEdit(
'<?= $row['nis']; ?>',
'<?= $row['nama_siswa']; ?>',
'<?= $row['nis']; ?>',
'6'
)">
<i class="bi bi-pencil"></i>
</button>

<!-- HAPUS -->
<a href="../../app/controllers/proses_siswa.php?hapus=<?= $row['nis']; ?>"
onclick="return confirm('Yakin hapus siswa?')">

<button class="hapus">
<i class="bi bi-trash"></i>
</button>

</a>

</td>

</tr>

<?php } ?>

</table>

</div>
</div>
</div>

<!-- ================= MODAL TAMBAH ================= -->
<div id="modalTambah" class="modal">
<div class="modal-content">

<h3>Tambah Siswa</h3>

<form action="../../app/controllers/proses_siswa.php" method="POST">

<input type="text" name="nama" placeholder="Nama siswa" required>
<input type="text" name="nis" placeholder="NIS" required>
<input type="text" name="nisn" placeholder="NISN" required>

<input type="text" name="kelas" value="6" readonly>

<select name="uid_rfid">
<option value="">-- Pilih UID RFID --</option>

<?php
mysqli_data_seek($rfid, 0);
while($r = mysqli_fetch_assoc($rfid)){
?>
<option value="<?= $r['uid_rfid']; ?>">
<?= $r['uid_rfid']; ?>
</option>
<?php } ?>

</select>

<button type="submit" name="tambah" class="btn-simpan">Simpan</button>
<button type="button" onclick="closeTambah()" class="btn-batal">Batal</button>

</form>

</div>
</div>

<!-- ================= MODAL EDIT ================= -->
<div id="modalEdit" class="modal">
<div class="modal-content">

<h3>Edit Siswa</h3>

<form action="../../app/controllers/proses_siswa.php" method="POST">

<input type="hidden" name="id" id="edit_id">

<input type="text" name="nama" id="edit_nama" required>
<input type="text" name="nis" id="edit_nis" required>
<input type="text" name="kelas" id="edit_kelas" readonly>

<select name="uid_rfid">
<option value="">-- Pilih UID RFID --</option>

<?php
mysqli_data_seek($rfid, 0);
while($r = mysqli_fetch_assoc($rfid)){
?>
<option value="<?= $r['uid_rfid']; ?>">
<?= $r['uid_rfid']; ?>
</option>
<?php } ?>

</select>

<button type="submit" name="edit" class="btn-simpan">Update</button>
<button type="button" onclick="closeEdit()" class="btn-batal">Batal</button>

</form>

</div>
</div>

<script>
function openTambah(){
document.getElementById("modalTambah").style.display="flex";
}

function closeTambah(){
document.getElementById("modalTambah").style.display="none";
}

function openEdit(id,nama,nis,kelas){
document.getElementById("modalEdit").style.display="flex";

document.getElementById("edit_id").value=id;
document.getElementById("edit_nama").value=nama;
document.getElementById("edit_nis").value=nis;
document.getElementById("edit_kelas").value=kelas;
}

function closeEdit(){
document.getElementById("modalEdit").style.display="none";
}
</script>

<script src="../layout/sidebar.js"></script>

</body>
</html>