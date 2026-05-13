<?php
session_start();
include '../../app/config/koneksi.php';

if (!isset($_SESSION['id_user'])) {
    header("Location: ../auth/login.html");
    exit;
}

$id_user = $_SESSION['id_user'];

// Ambil data user dengan role = guru
$query = $conn->query("SELECT * FROM user WHERE id_user='$id_user' AND role='guru'");
$user = $query->fetch_assoc();

// Kalau $user kosong, redirect ke login
if (!$user) {
    echo "<script>alert('Akun tidak ditemukan');window.location='../auth/login.html';</script>";
    exit;
}

// Tangani update username
if (isset($_POST['update_info'])) {
    $username = $_POST['username'] ?? '';
    if ($username) {
        $conn->query("UPDATE user SET username='$username' WHERE id_user='$id_user'");
        echo "<script>alert('Data berhasil diperbarui');window.location='guru_pengaturan.php';</script>";
        exit;
    } else {
        echo "<script>alert('Username tidak boleh kosong');</script>";
    }
}

// Tangani ganti password via modal
if (isset($_POST['update_password'])) {
    $password = $_POST['password'] ?? '';
    if ($password) {
        $password_hash = password_hash($password, PASSWORD_DEFAULT);
        $conn->query("UPDATE user SET password='$password_hash' WHERE id_user='$id_user'");
        echo "<script>alert('Password berhasil diperbarui');window.location='guru_pengaturan.php';</script>";
        exit;
    } else {
        echo "<script>alert('Password tidak boleh kosong');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Pengaturan Guru</title>
    <link rel="stylesheet" href="guru_pengaturan.css">
</head>
<body>

<!-- SIDEBAR -->
<div class="sidebar">
    <img src="../../public/img/logo1.png" alt="Logo">
    <div class="menu">
        <a href="guru_dashboard.php">🏠 Dashboard</a>
        <a href="guru_jadwal.php">🗓 Jadwal Pelajaran</a>
        <a href="guru_presensi.php">🧑‍🎓 Presensi Kelas</a>
        <a href="guru_rekap.php">📊 Rekap Presensi</a>
        <a class="active" href="guru_pengaturan.php">⚙ Pengaturan</a>
        <a href="../../app/controllers/logout.php" class="logout">🚪 Logout</a>
    </div>
</div>

<!-- CONTENT -->
<div class="content">
    <h1>⚙ Pengaturan Akun</h1>
    <p class="page-sub">Update username atau ganti password</p>

    <div class="table-box">
        <!-- Form Update Username & Email -->
        <form method="POST">
            <input type="hidden" name="update_info">
            <table class="filter-table">
                <tr>
                    <td><strong>Username</strong></td>
                    <td><input type="text" name="username" value="<?= htmlspecialchars($user['username']) ?>" required></td>
                </tr>
                <tr>
                    <td><strong>Email</strong></td>
                    <td><input type="email" name="email" value="<?= htmlspecialchars($user['email']) ?>" readonly></td>
                </tr>
                <tr>
                    <td></td>
                    <td>
                        <button type="submit" class="btn-submit">💾 Simpan Perubahan</button>
                        <button type="button" class="btn-submit" id="openModal">🔑 Ganti Password</button>
                    </td>
                </tr>
            </table>
        </form>
    </div>
</div>

<!-- MODAL GANTI PASSWORD -->
<div id="passwordModal" class="modal">
    <div class="modal-content">
        <span class="close">&times;</span>
        <h2>🔑 Ganti Password</h2>
        <form method="POST">
            <input type="hidden" name="update_password">
            <label>Password Baru</label>
            <input type="password" name="password" placeholder="Masukkan password baru" required>
            <button type="submit" class="btn-submit">💾 Update Password</button>
        </form>
    </div>
</div>

<script>
// Modal JS
var modal = document.getElementById("passwordModal");
var btn = document.getElementById("openModal");
var span = document.getElementsByClassName("close")[0];

btn.onclick = function() { modal.style.display = "block"; }
span.onclick = function() { modal.style.display = "none"; }
window.onclick = function(event) { if(event.target == modal){ modal.style.display = "none"; } }
</script>

</body>
</html>
