<?php
// Koneksi ke MySQL
$host = "localhost";
$user = "root";
$pass = "";
$db   = "attendsmart";

$conn = new mysqli($host, $user, $pass, $db);

// Cek koneksi
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Ambil UID dari NFC Tools (POST)
if(isset($_POST['uid'])) {

    $uid = $conn->real_escape_string($_POST['uid']);

    // Query insert
    $sql = "INSERT INTO rfid_card (uid) VALUES ('$uid')";

    if ($conn->query($sql) === TRUE) {
        echo "SUCCESS";
    } else {
        echo "ERROR: " . $conn->error;
    }

} else {
    echo "NO_UID";
}

$conn->close();
?>