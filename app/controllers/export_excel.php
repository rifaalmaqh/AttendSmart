<?php
include '../../app/config/koneksi.php';

header("Content-Type: application/vnd.ms-excel");
header("Content-Disposition: attachment; filename=rekap_presensi_".$_GET['tgl'].".xls");

$id_kelas = $_GET['kelas'] ?? '';
$tgl = $_GET['tgl'] ?? '';

$query = $conn->query("
    SELECT s.nis, s.nama_siswa, s.jenis_kelamin, p.waktu_absen
    FROM siswa s
    LEFT JOIN presensi p ON s.nis=p.nis_siswa AND DATE(p.waktu_absen)='$tgl'
    WHERE s.id_kelas='$id_kelas'
    ORDER BY s.nama_siswa
");

// Fungsi menentukan status Hadir / Terlambat / Tidak Hadir
function status($jam) {
    if (!$jam) return ["Tidak Hadir", "#f44336"]; // merah
    $jam_only = date("H:i:s", strtotime($jam)); // ambil hanya jam
    if ($jam_only > "06:45:00") return ["Terlambat", "#ffeb3b"]; // kuning
    return ["Hadir", "#4caf50"]; // hijau
}

echo "<table border='1'>
<tr>
<th>No</th><th>NIS</th><th>Nama</th><th>JK</th><th>Status</th><th>Jam Masuk</th>
</tr>";

$no=1;
while($row=$query->fetch_assoc()){
    $jam = $row['waktu_absen'] ?? null;
    list($st, $color) = status($jam); // ambil teks status + warna
    $jam_display = $jam ? date("H:i:s", strtotime($jam)) : '-';
    
    echo "<tr>
        <td>{$no}</td>
        <td>{$row['nis']}</td>
        <td>{$row['nama_siswa']}</td>
        <td>{$row['jenis_kelamin']}</td>
        <td style='background-color:{$color}; font-weight:bold;'>{$st}</td>
        <td>{$jam_display}</td>
    </tr>";
    $no++;
}
echo "</table>";
?>
