<?php
session_start();
include '../../app/config/koneksi.php';


if (!isset($_SESSION['id_user'])) {
    header("Location: ../auth/login.html");
    exit;
}

if ($_SESSION['role'] != 'viewer') {
    header("Location: ../auth/login.html");
    exit;
}

$username = $_SESSION['username'];
$role     = $_SESSION['role'];

// ==========================
// DATA SISWA
// ==========================
$siswa = mysqli_query($conn, "
    SELECT 
        siswa.nis,
        siswa.nisn,
        siswa.nama_siswa,
        siswa.id_kelas,
        rfid_card.uid_rfid
    FROM siswa
    LEFT JOIN rfid_card 
        ON siswa.nis = rfid_card.nis_siswa
    WHERE siswa.id_kelas = '7'
    ORDER BY siswa.nama_siswa ASC
");
?>

<!DOCTYPE html>
<html lang="id">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Data Siswa XII SIJA B</title>

<link rel="stylesheet" href="../layout/sidebar.css">
<link rel="stylesheet" href="siswa_ab.css">

<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

</head>

<body>

<?php include '../layout/sidebar_viewer.php'; ?>

<div class="main-content">

<?php include '../layout/header_guru.php'; ?>

<div class="content">

    <!-- HEADER -->
    <div class="page-header">

        <div>
            <h2>Data Siswa XII SIJA B</h2>
            <p>Monitoring data siswa kelas XII SIJA B</p>
        </div>

    <!-- TABLE -->
    <div class="table-wrapper">

        <table>

            <thead>

                <tr>
                    <th>No</th>
                    <th>Nama</th>
                    <th>NIS</th>
                    <th>NISN</th>
                    <th>UID RFID</th>
                    <th>Status RFID</th>
                </tr>

            </thead>

            <tbody>

            <?php
            $no = 1;

            while($row = mysqli_fetch_assoc($siswa)){
            ?>

            <tr>

                <td><?= $no++; ?></td>

                <td class="nama">
                    <?= $row['nama_siswa']; ?>
                </td>

                <td><?= $row['nis']; ?></td>

                <td><?= $row['nisn']; ?></td>


                <td>
                    <?= $row['uid_rfid'] 
                        ? $row['uid_rfid'] 
                        : '<span class="belum">Belum Terdaftar</span>'; ?>
                </td>

                <td>

                    <?php if($row['uid_rfid']){ ?>

                        <span class="badge aktif">
                            <i class="bi bi-check-circle-fill"></i>
                            Aktif
                        </span>

                    <?php } else { ?>

                        <span class="badge nonaktif">
                            <i class="bi bi-x-circle-fill"></i>
                            Belum
                        </span>

                    <?php } ?>

                </td>

            </tr>

            <?php } ?>

            </tbody>

        </table>

    </div>

</div>
</div>

<script src="../layout/sidebar.js"></script>

</body>
</html>
