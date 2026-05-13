<?php

include '../../app/config/koneksi.php';

$kelas_id   = $_POST['kelas_id'];
$kelas_nama = $_POST['kelas_nama'];
$tgl_awal   = $_POST['tgl_awal'];
$tgl_akhir  = $_POST['tgl_akhir'];

header("Content-Type: application/vnd-ms-excel");
header("Content-Disposition: attachment; filename=Rekap_$kelas_nama.xls");

$periode = new DatePeriod(
    new DateTime($tgl_awal),
    new DateInterval('P1D'),
    (new DateTime($tgl_akhir))->modify('+1 day')
);

$tanggal_list = [];

foreach ($periode as $tgl) {
    $tanggal_list[] = $tgl->format("Y-m-d");
}

?>

<table border="1">

<tr style="background:#08246a;color:white;">

    <th>Nama Siswa</th>

    <?php foreach($tanggal_list as $tgl): ?>
        <th><?= date("d", strtotime($tgl)) ?></th>
    <?php endforeach; ?>

    <th>H</th>
    <th>T</th>
    <th>A</th>
    <th>I</th>
    <th>S</th>

</tr>

<?php

$siswa = $conn->query("
SELECT *
FROM siswa
WHERE id_kelas='$kelas_id'
ORDER BY nama_siswa ASC
");

while($s = $siswa->fetch_assoc()):

$hadir = 0;
$telat = 0;
$alpha = 0;
$izin  = 0;
$sakit = 0;

?>

<tr>

<td>
<?= $s['nama_siswa'] ?>
</td>

<?php foreach($tanggal_list as $tgl):

$q = $conn->query("
SELECT status,waktu_absen
FROM presensi
WHERE nis_siswa='{$s['nis']}'
AND DATE(waktu_absen)='$tgl'
");

$status_badge = "A";

if($q->num_rows > 0){

    $p = $q->fetch_assoc();

    $status = $p['status'];

    if($status == "Hadir"){

        if($p['waktu_absen'] <= "$tgl 06:45:00"){

            $status_badge = "H";
            $hadir++;

        }else{

            $status_badge = "T";
            $telat++;
        }

    }elseif($status == "Izin"){

        $status_badge = "I";
        $izin++;

    }elseif($status == "Sakit"){

        $status_badge = "S";
        $sakit++;

    }else{

        $status_badge = "A";
        $alpha++;
    }

}else{

    $alpha++;
}

?>

<td align="center">
<?= $status_badge ?>
</td>

<?php endforeach; ?>

<td><?= $hadir ?></td>
<td><?= $telat ?></td>
<td><?= $alpha ?></td>
<td><?= $izin ?></td>
<td><?= $sakit ?></td>

</tr>

<?php endwhile; ?>

</table>