<?php

session_start();
include '../config/koneksi.php';

if(isset($_SESSION['role']) && $_SESSION['role'] == 'viewer'){
    die("Akses ditolak. Mode viewer hanya dapat melihat data.");
}

/* ================= TAMBAH SISWA ================= */

if(isset($_POST['tambah'])){

    $nama  = mysqli_real_escape_string($conn, $_POST['nama']);
    $nis   = mysqli_real_escape_string($conn, $_POST['nis']);
    $nisn  = mysqli_real_escape_string($conn, $_POST['nisn'] ?? '');
    $kelas = mysqli_real_escape_string($conn, $_POST['kelas']);
    $uid   = mysqli_real_escape_string($conn, $_POST['uid_rfid'] ?? '');

    mysqli_query($conn, "
        INSERT INTO siswa (nis, nisn, nama_siswa, id_kelas)
        VALUES ('$nis', '$nisn', '$nama', '$kelas')
    ");

    if($uid != ''){
        mysqli_query($conn, "
            UPDATE rfid_card 
            SET nis_siswa = '$nis' 
            WHERE uid_rfid = '$uid'
        ");
    }

    if($kelas == '7'){
        header("Location: ../../views/admin/admin_siswa_b.php?success=tambah");
    }else{
        header("Location: ../../views/admin/admin_siswa_a.php?success=tambah");
    }

    exit;
}

/* ================= EDIT SISWA ================= */

if(isset($_POST['edit'])){

    $id        = mysqli_real_escape_string($conn, $_POST['id']);
    $nama      = mysqli_real_escape_string($conn, $_POST['nama']);
    $nis       = mysqli_real_escape_string($conn, $_POST['nis']);
    $nisn      = mysqli_real_escape_string($conn, $_POST['nisn'] ?? '');
    $kelas     = mysqli_real_escape_string($conn, $_POST['kelas']);
    $uid_baru  = mysqli_real_escape_string($conn, $_POST['uid_rfid'] ?? '');

    mysqli_query($conn, "
        UPDATE rfid_card 
        SET nis_siswa = NULL 
        WHERE nis_siswa = '$id'
    ");

    mysqli_query($conn, "
        UPDATE siswa  
        SET 
            nis = '$nis',
            nisn = '$nisn',
            nama_siswa = '$nama',
            id_kelas = '$kelas'
        WHERE nis = '$id'
    ");

    if($uid_baru != ''){
        mysqli_query($conn, "
            UPDATE rfid_card 
            SET nis_siswa = NULL 
            WHERE uid_rfid = '$uid_baru'
        ");

        mysqli_query($conn, "
            UPDATE rfid_card 
            SET nis_siswa = '$nis'
            WHERE uid_rfid = '$uid_baru'
        ");
    }

    if($kelas == '7'){
        header("Location: ../../views/admin/admin_siswa_b.php?success=edit");
    }else{
        header("Location: ../../views/admin/admin_siswa_a.php?success=edit");
    }

    exit;
}

/* ================= HAPUS SISWA ================= */

if(isset($_GET['hapus'])){

    $nis = mysqli_real_escape_string($conn, $_GET['hapus']);
    $kelas = $_GET['kelas'] ?? '6';

    mysqli_query($conn, "
        UPDATE rfid_card 
        SET nis_siswa = NULL
        WHERE nis_siswa = '$nis'
    ");

    mysqli_query($conn, "
        DELETE FROM siswa 
        WHERE nis = '$nis'
    ");

    if($kelas == '7'){
        header("Location: ../../views/admin/admin_siswa_b.php?success=hapus");
    }else{
        header("Location: ../../views/admin/admin_siswa_a.php?success=hapus");
    }

    exit;
}

?>