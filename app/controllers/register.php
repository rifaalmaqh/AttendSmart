<?php
session_start();
include '../config/koneksi.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $nama_lengkap = trim($_POST['nama_lengkap']);
    $username     = trim($_POST['username']);
    $email        = trim($_POST['email']);
    $password     = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role         = trim($_POST['role']);

    $id_guru = null;

    $cek = $conn->prepare("SELECT id_user FROM user WHERE username = ? OR email = ?");
    $cek->bind_param("ss", $username, $email);
    $cek->execute();
    $result = $cek->get_result();

    if ($result->num_rows > 0) {
        echo "<script>
                alert('Username atau Email sudah digunakan!');
                window.location='../../views/auth/register.html';
              </script>";
        exit;
    }

    $query = "INSERT INTO user
        (nama_lengkap, username, email, password, role, id_guru)
        VALUES (?, ?, ?, ?, ?, ?)";

    $stmt = $conn->prepare($query);
    $stmt->bind_param(
        "sssssi",
        $nama_lengkap,
        $username,
        $email,
        $password,
        $role,
        $id_guru
    );

    if ($stmt->execute()) {
        echo "<script>
                alert('Registrasi berhasil!');
                window.location='../../views/auth/login.html';
              </script>";
    } else {
        echo "Registrasi gagal: " . $stmt->error;
    }
}
?>