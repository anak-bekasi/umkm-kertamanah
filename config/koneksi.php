<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "db_kertamanah"; // Samakan dengan nama database di desa-kertamanah/config/koneksi.php

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}
?>