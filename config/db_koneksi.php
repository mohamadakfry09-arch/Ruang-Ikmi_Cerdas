<?php
// config/db_koneksi.php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "ruang ikmi_cerdas";

$koneksi = mysqli_connect($host, $user, $pass, $db);

if (!$koneksi) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>