<?php
session_start();

// hapus semua session
$_SESSION = [];
session_unset();
session_destroy();

// cegah akses kembali ke halaman sebelumnya
header("Location: ../../views/auth/index.html");
exit;
?>
