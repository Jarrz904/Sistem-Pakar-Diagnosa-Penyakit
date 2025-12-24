<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "SP"; // GANTI jika nama DB berbeda

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>
