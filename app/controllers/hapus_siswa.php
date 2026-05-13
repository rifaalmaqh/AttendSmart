<?php
include "../config/koneksi.php";

// Ambil NIS dari URL
$nis = $_GET['nis'];

// 1️⃣ Hapus dulu relasi RFID jika ada
mysqli_query($conn, "
    UPDATE rfid_card 
    SET nis_siswa = NULL 
    WHERE nis_siswa = '$nis'
");

// 2️⃣ Hapus data siswa
mysqli_query($conn, "
    DELETE FROM siswa 
    WHERE nis = '$nis'
");

header("Location: ../../views/admin/admin_data_siswa.php?msg=deleted");
exit;
?>
