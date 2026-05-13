<?php
session_start();
include '../config/koneksi.php';

if (!isset($_SESSION['id_user'])) {
    header("Location: ../../views/auth/login.html");
    exit;
}

if (isset($_SESSION['role']) && $_SESSION['role'] == 'viewer') {
    die("Akses ditolak. Mode viewer hanya dapat melihat data.");
}

$id_kelas = $_POST['id_kelas'] ?? '';
$mapel = $_POST['mapel'] ?? [];

$time_slots = [
    "06:30" => "07:15",
    "07:15" => "08:00",
    "08:00" => "08:45",
    "08:45" => "09:30",
    "10:00" => "10:45",
    "10:45" => "11:30",
    "12:30" => "13:00",
    "13:00" => "13:45",
    "13:45" => "14:30",
    "14:30" => "15:15",
    "15:30" => "16:15",
    "16:15" => "17:00"
];

if ($id_kelas == '' || empty($mapel)) {
    header("Location: ../../views/admin/admin_mapel_a.php");
    exit;
}

foreach ($mapel as $hari => $jamData) {

    foreach ($jamData as $jam_mulai => $id_mapel) {

        if ($id_mapel == "") {
            continue;
        }

        if (!isset($time_slots[$jam_mulai])) {
            continue;
        }

        $jam_mulai_fix = $jam_mulai . ":00";
        $jam_selesai_fix = $time_slots[$jam_mulai] . ":00";

        $id_mapel = mysqli_real_escape_string($conn, $id_mapel);
        $hari = mysqli_real_escape_string($conn, $hari);
        $id_kelas_safe = mysqli_real_escape_string($conn, $id_kelas);

        $qGuru = mysqli_query($conn, "
            SELECT id_guru 
            FROM mata_pelajaran
            WHERE id_mapel = '$id_mapel'
        ");

        $dGuru = mysqli_fetch_assoc($qGuru);

        if (!$dGuru) {
            continue;
        }

        $id_guru = $dGuru['id_guru'];

        $cek = mysqli_query($conn, "
            SELECT id_jadwal 
            FROM jadwal_pelajaran
            WHERE id_kelas = '$id_kelas_safe'
            AND hari = '$hari'
            AND jam_mulai = '$jam_mulai_fix'
            AND jam_selesai = '$jam_selesai_fix'
        ");

        if (mysqli_num_rows($cek) > 0) {

            mysqli_query($conn, "
                UPDATE jadwal_pelajaran
                SET 
                    id_mapel = '$id_mapel',
                    id_guru = '$id_guru'
                WHERE
                    id_kelas = '$id_kelas_safe'
                    AND hari = '$hari'
                    AND jam_mulai = '$jam_mulai_fix'
                    AND jam_selesai = '$jam_selesai_fix'
            ");

        } else {

            mysqli_query($conn, "
                INSERT INTO jadwal_pelajaran
                (hari, jam_mulai, jam_selesai, id_mapel, id_guru, id_kelas)
                VALUES
                (
                    '$hari',
                    '$jam_mulai_fix',
                    '$jam_selesai_fix',
                    '$id_mapel',
                    '$id_guru',
                    '$id_kelas_safe'
                )
            ");
        }
    }
}

if ($id_kelas == 6) {
    header("Location: ../../views/admin/admin_mapel_a.php");
} else {
    header("Location: ../../views/admin/admin_mapel_b.php");
}

exit;
?>