<?php
include "../config/koneksi.php";

$nis           = $_POST['nis'];
$nisn          = $_POST['nisn'];
$nama_siswa    = $_POST['nama_siswa'];
$jk            = $_POST['jenis_kelamin'];
$id_kelas      = $_POST['id_kelas'];
$uid_rfid      = $_POST['uid_rfid'];

// INSERT ke tabel siswa (TANPA RFID)
$query = mysqli_query($conn, "
    INSERT INTO siswa (nis, nisn, nama_siswa, id_kelas, jenis_kelamin)
    VALUES ('$nis', '$nisn', '$nama_siswa', '$id_kelas', '$jk')
");

// Jika UID RFID dipilih
if ($uid_rfid != "") {
    mysqli_query($conn, "
        UPDATE rfid_card
        SET nis_siswa = '$nis'
        WHERE uid_rfid = '$uid_rfid'
    ");
}

header("Location: ../../views/admin/admin_siswa_b.php?msg=added");
exit;
?>
