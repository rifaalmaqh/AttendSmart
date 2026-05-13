<?php

$koneksi = new mysqli("localhost", "root", "", "attendsmart");

if ($koneksi->connect_error) {
    die("Koneksi gagal");
}

if (!isset($_GET['uid'])) {
    echo "UID tidak ditemukan";
    exit;
}

$uid = trim($_GET['uid']);

if ($uid == "") {
    echo "UID kosong";
    exit;
}

$cek = $koneksi->query("SELECT uid_rfid FROM rfid_card WHERE uid_rfid='$uid'");

if ($cek->num_rows > 0) {

    echo "UID sudah terdaftar";
    exit;

}

$sql = "INSERT INTO rfid_card (uid_rfid, tanggal_terdaftar)
        VALUES ('$uid', NOW())";

if ($koneksi->query($sql)) {

    echo "UID berhasil disimpan";

} else {

    echo "Gagal simpan";

}

?>