<?php
include '../config/koneksi.php';

$id = $_GET['id'];

// Hapus mapel terkait
$conn->query("DELETE FROM mata_pelajaran WHERE id_guru='$id'");

// Hapus guru
$conn->query("DELETE FROM guru WHERE id_guru='$id'");

header("Location: ../../views/admin/admin_data_guru.php?delete=success");
exit;
?>
