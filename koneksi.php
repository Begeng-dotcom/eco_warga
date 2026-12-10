<?php
$host     = "localhost";
$username = "root";
$password = "";
$database = "eco_warga";

$conn = new mysqli($host, $username, $password, $database);

if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}
?>
