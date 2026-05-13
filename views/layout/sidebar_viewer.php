<?php
if (!isset($_SESSION)) {
    session_start();
}
?>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
<div class="sidebar-overlay" id="sidebarOverlay"></div>
<div class="sidebar" id="sidebar">

    <!-- LOGO -->
    <div class="logo">
        <img src="../../public/img/logolatar1.png" alt="logo">
        <h3>AttendSmart</h3>
    </div>

    <!-- MENU -->
    <ul class="menu">
        <li><a href="../viewer/viewer_dashboard.php" class="menu-item">
            <i class="bi bi-grid-1x2-fill"></i>
            <span>Dashboard</span>
        </a></li>

        <li><a href="../viewer/viewer_data_siswa.php" class="menu-item">
            <i class="bi bi-people-fill"></i>
            <span>Data Siswa</span>
        </a></li>

        <li><a href="../viewer/viewer_jadwal.php" class="menu-item">
            <i class="bi bi-building"></i>
            <span>Data Kelas</span>
        </a></li>

        <li><a href="../viewer/viewer_presensi.php" class="menu-item">
            <i class="bi bi-calendar-check-fill"></i>
            <span>Presensi</span>
        </a></li>

        <li><a href="../viewer/viewer_rekap.php" class="menu-item">
            <i class="bi bi-bar-chart-line-fill"></i>
            <span>Laporan</span>
        </a></li>
    </ul>

    <!-- LOGOUT -->
    <div class="logout">
        <a href="../../app/controllers/logout.php">
            <i class="bi bi-box-arrow-right"></i>
            <span>Logout</span>
        </a>
    </div>

</div>