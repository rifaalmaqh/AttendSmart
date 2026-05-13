<?php
session_start();
include '../../app/config/koneksi.php';

if (!isset($_SESSION['id_user'])) {
    header("Location: ../auth/login.html");
    exit;
}

$username = $_SESSION['username'];
$role = $_SESSION['role'];
?>

<!DOCTYPE html>
<html>
<head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Data Jadwal</title>

    <link rel="stylesheet" href="../layout/sidebar.css">
    <link rel="stylesheet" href="admin_data_kelas.css">

</head>

<body>

<div class="wrapper">

    <?php include '../layout/sidebar.php'; ?>

    <div class="main-content">

        <?php include '../layout/header.php'; ?>

        <div class="content">
            <div class="main">
                <div class="header">
                    <h2>Data Jadwal Kelas SIJA</h2>
                    <p>Pilih kelas untuk melihat data siswa</p>
                </div>

                <div class="kelas-container">

                    <a href="admin_mapel_a.php" class="kelas-card">
                        <h3>XII SIJA A</h3>
                        <p>ID Kelas: 6</p>
                    </a>

                    <a href="admin_mapel_b.php" class="kelas-card">
                        <h3>XII SIJA B</h3>
                        <p>ID Kelas: 7</p>
                    </a>

                </div>
            </div>

        </div>


    </div>


<script src="../layout/sidebar.js"></script>

</body>
</html>