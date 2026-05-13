<?php
session_start();
include '../../app/config/koneksi.php';

if (!isset($_SESSION['id_user'])) {
    header("Location: ../auth/login.html");
    exit;
}

$username = $_SESSION['username'];
$role = $_SESSION['role'];

$id_kelas = 6;

/* ================= JAM SLOT ================= */

$time_slots = [
    ["06:30", "07:15"],
    ["07:15", "08:00"],
    ["08:00", "08:45"],
    ["08:45", "09:30"],
    ["09:30", "10:00"], // istirahat
    ["10:00", "10:45"],
    ["10:45", "11:30"],
    ["11:30", "12:30"], // istirahat
    ["12:30", "13:00"],
    ["13:00", "13:45"],
    ["13:45", "14:30"],
    ["14:30", "15:15"],
    ["15:15", "15:30"], // istirahat
    ["15:30", "16:15"],
    ["16:15", "17:00"]
];

$days = ["Senin","Selasa","Rabu","Kamis","Jumat"];

/* ================= JAM ISTIRAHAT ================= */

$jam_istirahat = [
    ["09:30", "10:00"],
    ["11:30", "12:30"],
    ["15:15", "15:30"]
];

/* ================= AMBIL DATA ================= */

$sql = "
    SELECT 
        j.hari,
        j.jam_mulai,
        j.jam_selesai,
        j.id_mapel,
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
        "id_mapel"=>$row['id_mapel'],
        "mapel"=>$row['nama_mapel'],
        "guru"=>$row['nama_guru']
    ];
}

/* ================= DATA MAPEL ================= */

$qMapel = mysqli_query($conn,"SELECT * FROM mata_pelajaran");
$mapelList = [];
while($m = mysqli_fetch_assoc($qMapel)){
    $mapelList[] = $m;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta charset="UTF-8">
<title>Jadwal XII SIJA A</title>

<link rel="stylesheet" href="../layout/sidebar.css">
<link rel="stylesheet" href="mapel_ab.css">

</head>

<body>

<div class="wrapper">

<?php include '../layout/sidebar.php'; ?>

<div class="main-content">

<?php include '../layout/header.php'; ?>

<div class="content">

<div class="header">
    <h2>Jadwal Pelajaran XII SIJA A</h2>
    <p>Kelola jadwal mata pelajaran</p>
</div>


<div class="top-action">
    <button class="btn-edit" onclick="aktifEdit()" type="button">Edit Jadwal</button>
</div>

<form action="../../app/controllers/proses_mapel.php" method="POST">
    <input type="hidden" name="id_kelas" value="6">


        <div class="table-container">

        <table class="jadwal">

        <thead>
        <tr>
            <th rowspan="2">Waktu</th>
            <th colspan="5">Hari</th>
        </tr>
        <tr>
            <?php foreach($days as $h): ?>
                <th><?= $h ?></th>
            <?php endforeach; ?>
        </tr>
        </thead>

        <tbody>

        <?php foreach($time_slots as $slot):

            $jam_mulai = $slot[0];
            $jam_selesai = $slot[1];

            $isBreak = false;

            foreach($jam_istirahat as $ist){
                if($jam_mulai == $ist[0] && $jam_selesai == $ist[1]){
                    $isBreak = true;
                    break;
                }
            }
        ?>

        <?php if($isBreak): ?>

        <tr class="break-row">
            <td class="time-col"><?= $jam_mulai ?> - <?= $jam_selesai ?></td>
            <td colspan="5" class="break-cell">ISTIRAHAT</td>
        </tr>

        <?php else: ?>

        <tr>

        <td class="time-col"><?= $jam_mulai ?> - <?= $jam_selesai ?></td>

        <?php foreach($days as $hari):

            $key = $hari."_".$jam_mulai.":00_".$jam_selesai.":00";

            $mapel = $data[$key]['mapel'] ?? "";
            $guru  = $data[$key]['guru'] ?? "";
            $id_mapel = $data[$key]['id_mapel'] ?? "";
        ?>

        <td>

            <span class="text-mapel">
                <?= $mapel ? $mapel."<br><small>".$guru."</small>" : "-" ?>
            </span>

            <select name="mapel[<?= $hari ?>][<?= $jam_mulai ?>]" class="input-edit">

                <option value="">-</option>

                <?php foreach($mapelList as $m): ?>
                <option value="<?= $m['id_mapel'] ?>" <?= ($id_mapel == $m['id_mapel']) ? 'selected' : '' ?> >
                    <?= $m['nama_mapel'] ?>
                </option>
                <?php endforeach; ?>

            </select>

        </td>

        <?php endforeach; ?>

        </tr>

        <?php endif; ?>

        <?php endforeach; ?>

        </tbody>

        </table>

        </div>

        <div class="simpan-container">
            <button type="submit" class="btn-simpan" id="btnSimpan">
                Simpan
            </button>
        </div>

    </form>

</div>

</div>
</div>

<script>
function aktifEdit(){
    document.querySelectorAll(".input-edit").forEach(i => i.style.display="block");
    document.querySelectorAll(".text-mapel").forEach(t => t.style.display="none");
    document.getElementById("btnSimpan").style.display="inline-block";
}
</script>

<script src="../layout/sidebar.js"></script>

</body>
</html>