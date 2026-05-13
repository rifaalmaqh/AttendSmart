<?php
include '../config/koneksi.php';

if(isset($_POST['edit'])){

    $nis = $_POST['nis'];
    $status = $_POST['status'];
    $jam = $_POST['jam'];
    $tanggal = date("Y-m-d");

    if($status == "Tidak Hadir"){

        mysqli_query($conn,"
            DELETE FROM presensi 
            WHERE nis_siswa='$nis'
            AND DATE(waktu_absen)='$tanggal'
        ");

    }else{

        $waktu = $tanggal." ".$jam.":00";

        $cek = mysqli_query($conn,"
            SELECT * FROM presensi
            WHERE nis_siswa='$nis'
            AND DATE(waktu_absen)='$tanggal'
        ");

        if(mysqli_num_rows($cek) > 0){

            mysqli_query($conn,"
                UPDATE presensi
                SET waktu_absen='$waktu'
                WHERE nis_siswa='$nis'
                AND DATE(waktu_absen)='$tanggal'
            ");

        }else{

            mysqli_query($conn,"
                INSERT INTO presensi(nis_siswa,waktu_absen)
                VALUES('$nis','$waktu')
            ");
        }
    }

    header("Location: ../../views/admin/admin_data_presensi.php");
}