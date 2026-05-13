<?php
session_start();
include '../../app/config/koneksi.php';

if (
    $_SESSION['role'] != 'guru' &&
    $_SESSION['role'] != 'viewer'
){
    header("Location: ../../index.html");
    exit;
}

$username = $_SESSION['username'];
$role = $_SESSION['role'];

$id_kelas = 7;

// JAM SLOT
$time_slots = [
    ["06:30", "07:15"],
    ["07:15", "08:00"],
    ["08:00", "08:45"],
    ["08:45", "09:30"],
    ["09:30", "10:00"],
    ["10:00", "10:45"],
    ["10:45", "11:30"],
    ["11:30", "12:15"],
    ["12:15", "13:00"],
    ["13:00", "13:45"],
    ["13:45", "14:30"],
    ["14:30", "15:15"],
    ["15:15", "15:30"],
    ["15:30", "16:15"],
    ["16:15", "17:00"]
];

$days = ["Senin","Selasa","Rabu","Kamis","Jumat"];

// ambil jadwal
$sql = "
    SELECT 
        j.hari,
        j.jam_mulai,
        j.jam_selesai,
        mp.nama_mapel,
        g.nama_guru
    FROM jadwal_pelajaran j
    LEFT JOIN mata_pelajaran mp ON mp.id_mapel = j.id_mapel
    LEFT JOIN guru g ON g.id_guru = j.id_guru
    WHERE j.id_kelas = $id_kelas
";

$res = mysqli_query($conn,$sql);

$data = [];

while($row = mysqli_fetch_assoc($res)){
    $key = $row['hari']."_".$row['jam_mulai']."_".$row['jam_selesai'];

    $data[$key] = [
        "mapel"=>$row['nama_mapel'],
        "guru"=>$row['nama_guru']
    ];
}
?>

<!DOCTYPE html>
<html lang="id">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Jadwal XII SIJA B</title>

<link rel="stylesheet" href="../layout/sidebar.css">
<link rel="stylesheet" href="mapel_ab.css">

</head>

<body>

<div class="main-wrapper">

    <?php include '../layout/sidebar_guru.php'; ?>

    <div class="main-content">

        <?php include '../layout/header_guru.php'; ?>

        <div class="content">

            <div class="main">

                <div class="header">
                    <h2>Jadwal Pelajaran XII SIJA B</h2>
                    <p>Kelola jadwal mata pelajaran kelas SIJA A</p>
                </div>

                <div class="table-container">

                    <table class="jadwal">

                        <thead>

                            <tr>
                                <th rowspan="2">Waktu</th>
                                <th colspan="2">Senin</th>
                                <th colspan="2">Selasa</th>
                                <th colspan="2">Rabu</th>
                                <th colspan="2">Kamis</th>
                                <th colspan="2">Jumat</th>
                            </tr>

                            <tr>
                                <?php for($i=0;$i<5;$i++): ?>
                                    <th>Mapel</th>
                                    <th>Guru</th>
                                <?php endfor; ?>
                            </tr>

                        </thead>

                        <tbody>

                        <?php foreach($time_slots as $slot):

                            $jam_mulai=$slot[0];
                            $jam_selesai=$slot[1];
                        ?>

                        <tr>

                            <td class="time-col">
                                <?= $jam_mulai ?> - <?= $jam_selesai ?>
                            </td>

                            <?php foreach($days as $hari):

                                $key = $hari."_".$jam_mulai.":00_".$jam_selesai.":00";

                                if(isset($data[$key])){
                                    $mapel=$data[$key]['mapel'];
                                    $guru=$data[$key]['guru'];
                                }else{
                                    $mapel="";
                                    $guru="";
                                }
                            ?>

                            <td>

                                <span class="text-mapel">
                                    <?= $mapel ? $mapel : "-" ?>
                                </span>

                                <input
                                    type="text"
                                    name="mapel[<?= $hari ?>][<?= $jam_mulai ?>]"
                                    value="<?= $mapel ?>"
                                    class="input-edit"
                                >

                            </td>

                            <td>

                                <span class="text-mapel">
                                    <?= $guru ? $guru : "-" ?>
                                </span>

                                <input
                                    type="text"
                                    name="guru[<?= $hari ?>][<?= $jam_mulai ?>]"
                                    value="<?= $guru ?>"
                                    class="input-edit"
                                >

                            </td>

                            <?php endforeach; ?>

                        </tr>

                        <?php endforeach; ?>

                        </tbody>

                    </table>

                </div>

            </div>

        </div>

    </div>

</div>

<!-- SIDEBAR SCRIPT -->
<script src="../layout/sidebar.js"></script>

<script>

function aktifEdit(){

    let inputs = document.querySelectorAll(".input-edit");
    let texts = document.querySelectorAll(".text-mapel");

    inputs.forEach(function(i){
        i.style.display = "block";
    });

    texts.forEach(function(t){
        t.style.display = "none";
    });

    document.getElementById("btnSimpan").style.display = "inline-block";
}

</script>

</body>
</html>