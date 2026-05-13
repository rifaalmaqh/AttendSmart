<?php
include '../../app/config/koneksi.php';

$filter = $_GET['kelas'] ?? 'all';

$whereKelas = "";

if($filter == '6'){
    $whereKelas = "AND kelas.id_kelas = '6'";
}
elseif($filter == '7'){
    $whereKelas = "AND kelas.id_kelas = '7'";
}

$query = mysqli_query($conn, "
    SELECT 
        siswa.nama_siswa,
        kelas.nama_kelas,
        presensi.waktu_absen

    FROM presensi

    JOIN siswa 
    ON siswa.nis = presensi.nis_siswa

    JOIN kelas 
    ON kelas.id_kelas = siswa.id_kelas

    WHERE DATE(presensi.waktu_absen) = CURDATE()
    $whereKelas

    ORDER BY presensi.waktu_absen DESC

    LIMIT 5
");

if(mysqli_num_rows($query) > 0){

    while($row = mysqli_fetch_assoc($query)){

        $nama  = $row['nama_siswa'];
        $kelas = $row['nama_kelas'];
        $jam   = date("H:i:s", strtotime($row['waktu_absen']));

        echo "
        <tr>
            <td>$nama</td>
            <td>$kelas</td>
            <td>$jam</td>
        </tr>
        ";
    }

}else{

    echo "
    <tr>
        <td colspan='3' class='empty'>
            Belum ada scan hari ini
        </td>
    </tr>
    ";
}
?>