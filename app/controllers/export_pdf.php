<?php
include '../../app/config/koneksi.php';

$kelas = $_GET['kelas'];
$tanggal = $_GET['tanggal'];

$kelas_id = ($kelas == "XII SIJA A") ? 6 : 7;

// header untuk download sebagai excel
header("Content-Type: application/vnd.ms-excel");
header("Content-Disposition: attachment; filename=Laporan_$kelas-$tanggal.xls");

// data siswa
$siswa = $conn->query("SELECT * FROM siswa WHERE id_kelas = $kelas_id ORDER BY nama_siswa ASC");

echo "<table border='1'>
<tr>
    <th>No</th>
    <th>NIS</th>
    <th>NISN</th>
    <th>Nama</th>
    <th>L/P</th>
    <th>Status</th>
    <th>Jam Masuk</th>
</tr>";

$no = 1;

while ($s = $siswa->fetch_assoc()) {
    $nis = $s['nis'];

    $q = $conn->query("
        SELECT status, waktu_absen 
        FROM presensi
        WHERE nis_siswa = '$nis'
        AND DATE(waktu_absen) = '$tanggal'
        LIMIT 1
    ");

    $status = "Tidak Hadir";
    $jam = "-";

    if ($q->num_rows > 0) {
        $p = $q->fetch_assoc();

        $jam = date("H:i", strtotime($p['waktu_absen']));

        if ($p['waktu_absen'] <= "$tanggal 06:45:00") {
            $status = "Hadir";
        } else {
            $status = "Terlambat";
        }
    }

    echo "
    <tr>
        <td>$no</td>
        <td>{$s['nis']}</td>
        <td>{$s['nisn']}</td>
        <td>{$s['nama_siswa']}</td>
        <td>{$s['jenis_kelamin']}</td>
        <td>$status</td>
        <td>$jam</td>
    </tr>";
    $no++;
}

echo "</table>";
?>
