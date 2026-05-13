<?php
// pastikan session aman
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

include '../config/koneksi.php';

// hanya boleh akses via POST
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: ../../views/auth/login.html");
    exit;
}

// ambil input
$username = trim($_POST['username']);
$password = trim($_POST['password']);

// validasi kosong
if (empty($username) || empty($password)) {
    echo "<script>alert('Username dan Password wajib diisi!'); 
          window.location='../../views/auth/login.html';</script>";
    exit;
}

// query user
$query = "SELECT id_user, nama_lengkap, username, password, role 
          FROM user WHERE username = ?";
$stmt = $conn->prepare($query);

if (!$stmt) {
    die("Query Error: " . $conn->error);
}

$stmt->bind_param("s", $username);
$stmt->execute();
$result = $stmt->get_result();

// cek user ditemukan
if ($result->num_rows === 1) {

    $user = $result->fetch_assoc();

    // verifikasi password
    if (password_verify($password, $user['password'])) {

        // regenerate session biar aman
        session_regenerate_id(true);

        // simpan session
        $_SESSION['id_user']       = $user['id_user'];
        $_SESSION['username']      = $user['username'];
        $_SESSION['nama_lengkap']  = $user['nama_lengkap'];
        $_SESSION['role']          = $user['role'];

        // redirect sesuai role
        if ($user['role'] === 'admin') {
            header("Location: ../../views/admin/admin_dashboard.php");
        } elseif ($user['role'] === 'guru') {
            header("Location: ../../views/guru/guru_dashboard.php");
        } elseif ($user['role'] === 'viewer') {
            header("Location: ../../views/viewer/viewer_dashboard.php");
        } else {
            // fallback kalau role aneh
            session_destroy();
            echo "<script>alert('Role tidak dikenali!'); 
                  window.location='../../views/auth/login.html';</script>";
        }

        exit;

    } else {
        echo "<script>alert('Password salah!'); 
              window.location='../../views/auth/login.html';</script>";
        exit;
    }

} else {
    echo "<script>alert('Username tidak ditemukan!'); 
          window.location='../../views/auth/login.html';</script>";
    exit;
}
?>