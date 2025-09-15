<?php
$host = "localhost";
$user = "xirpl1-23";          // default user XAMPP
$pass = "0102958087";              // default password kosong
$db   = "db_xirpl1-23_1"; // nama database

$mysqli = mysqli_connect($host, $user, $pass, $db);

if (mysqli_connect_errno()) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}
?>
