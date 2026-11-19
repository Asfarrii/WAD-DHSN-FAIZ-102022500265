<?php
$host = "localhost";
$username = "root";
$password = "";
$db = "db_rental";
$port = 3306;

$conn = mysqli_connect($host, $username, $password, $db, $port);

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>