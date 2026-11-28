<?php
$host = "sql300.infinityfree.com";
$user = "if0_43548835";
$pass = "sanfai23";
$db   = "if0_43548835_database";

$koneksi = mysqli_connect($host, $user, $pass, $db);

if (!$koneksi) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>
