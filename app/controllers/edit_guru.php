<?php
include '../config/koneksi.php';

$id = $_POST['id_guru'];
$nama = $_POST['nama_guru'];
$nip = $_POST['nip'];

$conn->query("
UPDATE guru
SET
nama_guru='$nama',
nip='$nip'
WHERE id_guru='$id'
");

/* RESET MAPEL LAMA */

$conn->query("
UPDATE mata_pelajaran
SET id_guru = NULL
WHERE id_guru='$id'
");

/* MAPEL PILIHAN */

if(isset($_POST['mapel'])){

    foreach($_POST['mapel'] as $id_mapel){

        $conn->query("
        UPDATE mata_pelajaran
        SET id_guru='$id'
        WHERE id_mapel='$id_mapel'
        ");
    }
}

/* TAMBAH MAPEL BARU */

if(!empty($_POST['mapel_baru'])){

    $mapel_baru = $_POST['mapel_baru'];

    $conn->query("
    INSERT INTO mata_pelajaran
    (nama_mapel,id_guru)
    VALUES
    ('$mapel_baru','$id')
    ");
}

header("Location: ../../views/admin/admin_data_guru.php");
?>