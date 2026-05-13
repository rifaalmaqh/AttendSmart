<?php
session_start();
include '../../app/config/koneksi.php';

if (!isset($_SESSION['id_user'])) {
    header("Location: ../auth/login.html");
    exit;
}

$user_id = $_SESSION['id_user'];

$qUser = $conn->query("
SELECT username, role 
FROM user 
WHERE id_user='$user_id'
");

$data_user = $qUser->fetch_assoc();

$username = $data_user['username'];
$role = $data_user['role'];

$sql = "
SELECT 
    g.id_guru,
    g.nama_guru,
    g.nip,
    GROUP_CONCAT(m.nama_mapel SEPARATOR ', ') as mapel
FROM guru g

LEFT JOIN mata_pelajaran m
ON g.id_guru = m.id_guru

GROUP BY g.id_guru

ORDER BY g.nama_guru ASC
";

$result = $conn->query($sql);

$mapel = $conn->query("
SELECT * FROM mata_pelajaran
ORDER BY nama_mapel ASC
");
?>

<!DOCTYPE html>
<html lang="id">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Data Guru - AttendSmart</title>

<link rel="stylesheet" href="../layout/sidebar.css">
<link rel="stylesheet" href="admin_data_guru.css">

<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

</head>

<body>

<?php include '../layout/sidebar.php'; ?>

<div class="main-content">

<?php include '../layout/header.php'; ?>

<div class="content">

<div class="page-header">
    <h2>Data Guru</h2>
    <p>Kelola seluruh data guru AttendSmart</p>
</div>

<button class="btn-tambah" onclick="openTambahModal()">
    <i class="bi bi-plus-circle"></i>
    Tambah Guru
</button>

<div class="table-container">

<table>

<thead>
<tr>
    <th>ID</th>
    <th>Nama Guru</th>
    <th>NIP</th>
    <th>Mata Pelajaran</th>
    <th>Aksi</th>
</tr>
</thead>

<tbody>

<?php while($row = $result->fetch_assoc()): ?>

<tr>

<td><?= $row['id_guru']; ?></td>

<td><?= $row['nama_guru']; ?></td>

<td><?= $row['nip']; ?></td>

<td>
    <div class="mapel-list">
        <?= $row['mapel'] ?: '-'; ?>
    </div>
</td>

<td class="aksi">

<button class="edit-btn"

onclick="openEditModal(
'<?= $row['id_guru']; ?>',
'<?= $row['nama_guru']; ?>',
'<?= $row['nip']; ?>'
)">

<i class="bi bi-pencil-square"></i>

</button>

<a href="../../app/controllers/hapus_guru.php?id=<?= $row['id_guru']; ?>"
class="delete-btn"
onclick="return confirm('Yakin hapus guru?')">

<i class="bi bi-trash"></i>

</a>

</td>

</tr>

<?php endwhile; ?>

</tbody>

</table>

</div>

</div>
</div>

<!-- MODAL TAMBAH -->

<div id="modalTambah" class="modal">

<div class="modal-content">

<h3>Tambah Guru</h3>

<form action="../../app/controllers/tambah_guru.php" method="POST">

<input type="text"
name="nama_guru"
placeholder="Nama Guru"
required>

<input type="text"
name="nip"
placeholder="NIP"
required>

<label>Mata Pelajaran</label>

<select name="mapel[]" multiple class="select-mapel">

<?php
mysqli_data_seek($mapel,0);

while($m = $mapel->fetch_assoc()):
?>

<option value="<?= $m['id_mapel']; ?>">
<?= $m['nama_mapel']; ?>
</option>

<?php endwhile; ?>

</select>

<input type="text"
name="mapel_baru"
placeholder="Tambah mapel baru">

<button type="submit" class="btn-save">
Simpan
</button>

<button type="button"
onclick="closeTambahModal()"
class="btn-cancel">

Batal

</button>

</form>

</div>
</div>

<!-- MODAL EDIT -->

<div id="modalEdit" class="modal">

<div class="modal-content">

<h3>Edit Guru</h3>

<form action="../../app/controllers/edit_guru.php" method="POST">

<input type="hidden"
name="id_guru"
id="edit_id">

<input type="text"
name="nama_guru"
id="edit_nama"
required>

<input type="text"
name="nip"
id="edit_nip"
required>

<label>Mata Pelajaran</label>

<select name="mapel[]" multiple class="select-mapel" id="edit_mapel">

<?php
$qMapelEdit = $conn->query("
SELECT * FROM mata_pelajaran
ORDER BY nama_mapel ASC
");

while($m = $qMapelEdit->fetch_assoc()):
?>

<option value="<?= $m['id_mapel']; ?>">
<?= $m['nama_mapel']; ?>
</option>

<?php endwhile; ?>

</select>

<input type="text"
name="mapel_baru"
placeholder="Tambah mapel baru">

<button type="submit"
class="btn-save">

Update

</button>

<button type="button"
onclick="closeEditModal()"
class="btn-cancel">

Batal

</button>

</form>

</div>
</div>

<script>

function openTambahModal(){
    document.getElementById("modalTambah").style.display = "flex";
}

function closeTambahModal(){
    document.getElementById("modalTambah").style.display = "none";
}

function openEditModal(id,nama,nip){

    document.getElementById("modalEdit").style.display = "flex";

    document.getElementById("edit_id").value = id;
    document.getElementById("edit_nama").value = nama;
    document.getElementById("edit_nip").value = nip;
}

function closeEditModal(){
    document.getElementById("modalEdit").style.display = "none";
}

</script>

<script src="../layout/sidebar.js"></script>

</body>
</html>