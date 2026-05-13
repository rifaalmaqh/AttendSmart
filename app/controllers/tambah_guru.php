<?php
include '../config/koneksi.php';

$nama_guru = $_POST['nama_guru'];
$nip = $_POST['nip'];

$conn->query("
INSERT INTO guru (nama_guru,nip)
VALUES ('$nama_guru','$nip')
");

$id_guru = $conn->insert_id;

/* MAPEL DROPDOWN */

if(isset($_POST['mapel'])){

    foreach($_POST['mapel'] as $id_mapel){

        $conn->query("
        UPDATE mata_pelajaran
        SET id_guru='$id_guru'
        WHERE id_mapel='$id_mapel'
        ");
    }
}

/* MAPEL BARU */

if(!empty($_POST['mapel_baru'])){

    $mapel_baru = $_POST['mapel_baru'];

    $conn->query("
    INSERT INTO mata_pelajaran
    (nama_mapel,id_guru)
    VALUES
    ('$mapel_baru','$id_guru')
    ");
}

header("Location: ../../views/admin/admin_data_guru.php");
?>