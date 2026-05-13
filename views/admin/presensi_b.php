<?php
session_start();
include '../../app/config/koneksi.php';

if (!isset($_SESSION['id_user'])) {
    header("Location: ../auth/login.html");
    exit;
}

$username = $_SESSION['username'];
$role = $_SESSION['role'];

$id_kelas = 7;
$tanggal = date("Y-m-d");

$siswa = mysqli_query($conn, "
    SELECT 
        siswa.nis,
        siswa.nisn,
        siswa.nama_siswa,
        siswa.jenis_kelamin,
        presensi.waktu_absen
    FROM siswa
    LEFT JOIN presensi 
        ON siswa.nis = presensi.nis_siswa 
        AND DATE(presensi.waktu_absen) = '$tanggal'
    WHERE siswa.id_kelas = '$id_kelas'
    ORDER BY siswa.nama_siswa ASC
");

function cekStatus($jam)
{
    if (!$jam) return "Tidak Hadir";
    if (date("H:i:s", strtotime($jam)) > "06:45:00") return "Terlambat";
    return "Hadir";
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta charset="UTF-8">
<title>Presensi Admin</title>

<link rel="stylesheet" href="../layout/sidebar.css">
<link rel="stylesheet" href="presensi.css">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

</head>

<body>

<?php include '../layout/sidebar.php'; ?>

<div class="main-content">

<?php include '../layout/header.php'; ?>

<div class="content">

<h2>Presensi Hari Ini - XII SIJA B</h2>

<div class="table-container">

<table class="presensi-table">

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

<?php
$no = 1;
while($row = mysqli_fetch_assoc($siswa)){

    $jam = $row['waktu_absen'];
    $status = cekStatus($jam);

    // warna status
    if($status == "Hadir") $badge = "hadir";
    else if($status == "Terlambat") $badge = "telat";
    else $badge = "alpha";
?>

<tr>
<td><?= $no++; ?></td>
<td><?= $row['nis']; ?></td>
<td><?= $row['nisn']; ?></td>
<td class="nama"><?= $row['nama_siswa']; ?></td>
<td><?= $row['jenis_kelamin']; ?></td>

<td>
<span class="badge <?= $badge ?>">
<?= $status ?>
</span>
</td>

<td><?= $jam ? date("H:i", strtotime($jam)) : "-" ?></td>

<td>
<button class="btn-edit"
onclick="openEdit(
'<?= $row['nis']; ?>',
'<?= $status; ?>',
'<?= $jam; ?>'
)">
<i class="bi bi-pencil-square"></i>
</button>
</td>

</tr>

<?php } ?>

</table>

</div>

</div>
</div>
</div>

<!-- MODAL -->
<div id="modalEdit" class="modal">
<div class="modal-content">

<h3>Edit Presensi</h3>

<form action="../../app/controllers/proses_presensi.php" method="POST">

<input type="hidden" name="nis" id="edit_nis">

<label>Status</label>
<select name="status" id="edit_status">
<option value="Hadir">Hadir</option>
<option value="Terlambat">Terlambat</option>
<option value="Tidak Hadir">Tidak Hadir</option>
</select>

<label>Jam Masuk</label>
<input type="time" name="jam" id="edit_jam">

<button type="submit" name="edit" class="btn-simpan">Update</button>
<button type="button" onclick="closeEdit()" class="btn-batal">Batal</button>

</form>

</div>
</div>

<script>
function openEdit(nis,status,jam){
    document.getElementById("modalEdit").style.display="flex";
    document.getElementById("edit_nis").value=nis;
    document.getElementById("edit_status").value=status;

    if(jam){
        document.getElementById("edit_jam").value = jam.substring(11,16);
    }
}

function closeEdit(){
    document.getElementById("modalEdit").style.display="none";
}
</script>

<script src="../layout/sidebar.js"></script>

</body>
</html>