<?php
$server = "localhost"; // Server database
$username = "root"; // Username default XAMPP
$password = ""; // Kosongkan jika tidak ada password
$database = "celinecollection"; // Nama database Anda

// Membuat koneksi
$conn = mysqli_connect($server, $username, $password, $database);

// Periksa koneksi
if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>