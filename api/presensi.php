<?php

date_default_timezone_set("Asia/Jakarta");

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

# =========================
# 1. CEK UID RFID
# =========================

$rfid = $koneksi->query("SELECT * FROM rfid_card WHERE uid_rfid='$uid'");

if ($rfid->num_rows == 0) {

    // SIMPAN UID BARU
    $koneksi->query("
        INSERT INTO rfid_card (uid_rfid, tanggal_terdaftar)
        VALUES ('$uid', NOW())
    ");

    echo "UID_BARU"; // penting untuk Arduino
    exit;
}

# =========================
# 2. AMBIL DATA SISWA
# =========================

$siswa = $koneksi->query("SELECT * FROM siswa WHERE nis='$nis'");
$data_siswa = $siswa->fetch_assoc();

$id_kelas = $data_siswa['id_kelas'];

# =========================
# 3. CEK JADWAL HARI INI
# =========================

$hari = date("l");

$hari_indonesia = array(
    "Monday" => "Senin",
    "Tuesday" => "Selasa",
    "Wednesday" => "Rabu",
    "Thursday" => "Kamis",
    "Friday" => "Jumat",
    "Saturday" => "Sabtu",
    "Sunday" => "Minggu"
);

$hari = $hari_indonesia[$hari];

$jadwal = $koneksi->query("
    SELECT * FROM jadwal_pelajaran
    WHERE hari='$hari'
    AND id_kelas='$id_kelas'
    LIMIT 1
");

$id_jadwal = NULL;

if ($jadwal->num_rows > 0) {
    $data_jadwal = $jadwal->fetch_assoc();
    $id_jadwal = $data_jadwal['id_jadwal'];
}



# =========================
# 4. CEK SUDAH ABSEN ATAU BELUM
# =========================

$tanggal_hari_ini = date("Y-m-d");

$cek_presensi = $koneksi->query("
    SELECT * FROM presensi
    WHERE nis_siswa='$nis'
    AND DATE(waktu_absen)='$tanggal_hari_ini'
");

if ($cek_presensi->num_rows > 0) {
    echo "Sudah absen hari ini";
    exit;
}

# =========================
# 5. TENTUKAN STATUS
# =========================

$jam_sekarang = date("H:i:s");

if ($jam_sekarang >= "05:30:00" && $jam_sekarang <= "06:30:00") {
    $status = "Hadir";
}
elseif ($jam_sekarang > "06:30:00" && $jam_sekarang <= "08:00:00") {
    $status = "Terlambat";
}
else {
    $status = "Alpha";
}

$keterangan = "";

# =========================
# 6. INSERT PRESENSI
# =========================

$sql = "INSERT INTO presensi
        (nis_siswa, id_jadwal, status, keterangan, waktu_absen)
        VALUES
        ('$nis', '$id_jadwal', '$status', '$keterangan', NOW())";

if ($koneksi->query($sql)) {

    echo "Presensi berhasil | NIS: $nis | Status: $status";

} else {

    echo "Gagal presensi";

}

?>