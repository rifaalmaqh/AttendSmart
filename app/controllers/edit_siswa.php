<?php
session_start();
include '../config/koneksi.php';

if (!isset($_SESSION['id_user'])) {
    header("Location: ../../views/auth/login.html");
    exit;
}

$nis             = $_POST['nis'];
$nisn            = $_POST['nisn'];
$nama_siswa      = $_POST['nama_siswa'];
$id_kelas        = $_POST['id_kelas'];
$jenis_kelamin   = $_POST['jenis_kelamin'];
$uid_rfid_baru   = $_POST['uid_rfid'];

// ==== Ambil UID lama siswa ====
$cek = $conn->query("SELECT uid_rfid FROM rfid_card WHERE nis_siswa='$nis'")->fetch_assoc();
$uid_lama = $cek['uid_rfid'] ?? NULL;

// ======================
//      UPDATE SISWA
// ======================
$conn->query("
    UPDATE siswa SET 
        nisn='$nisn',
        nama_siswa='$nama_siswa',
        id_kelas='$id_kelas',
        jenis_kelamin='$jenis_kelamin'
    WHERE nis='$nis'
");

// ======================
//   HANDLE UID RFID
// ======================

// 1. Jika tidak pakai RFID
if ($uid_rfid_baru == "" || $uid_rfid_baru == null) {
    if ($uid_lama) {
        $conn->query("UPDATE rfid_card SET nis_siswa=NULL WHERE uid_rfid='$uid_lama'");
    }
}
// 2. Jika pakai RFID baru
else {
    // Kosongkan UID lama kalau beda
    if ($uid_lama && $uid_lama != $uid_rfid_baru) {
        $conn->query("UPDATE rfid_card SET nis_siswa=NULL WHERE uid_rfid='$uid_lama'");
    }

    // Bind UID baru ke siswa
    $conn->query("UPDATE rfid_card SET nis_siswa='$nis' WHERE uid_rfid='$uid_rfid_baru'");
}

header("Location: ../../views/admin/admin_data_siswa.php?status=updated");
exit;
