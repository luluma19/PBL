<?php
$host = "sql309.infinityfree.com";
$user = "if0_40318766";
$pass = "gazebo1912";
$db   = "if0_40318766_pikk";

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
