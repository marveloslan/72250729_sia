<?php
// koneksi.php
declare(strict_types=1);
$host = "localhost";
$user = "root";
$pass = "";
$db = "db_729";
$koneksi = new mysqli($host, $user, $pass, $db);
$conn = $koneksi;
if ($koneksi->connect_error) {
 die("Koneksi basis data gagal: " . $koneksi->connect_error);
}
?>