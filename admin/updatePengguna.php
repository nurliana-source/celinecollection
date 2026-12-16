<?php
include "../koneksi.php";
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Validasi ID dari POST
if (!isset($_POST['Id_pengguna']) || !ctype_digit($_POST['Id_pengguna'])) {
    echo "<script>alert('ID Pengguna tidak valid!'); window.location.href = 'pengguna.php';</script>";
    exit();
}

$Id_pengguna = $_POST['Id_pengguna'];
$pengguna    = $_POST['pengguna'];
$password    = $_POST['password'];

// Hash password baru jika diisi
$passwordHash = !empty($password) ? password_hash($password, PASSWORD_DEFAULT) : null;

// Ambil gambar lama dari database
$query = "SELECT gambar_profil FROM pengguna WHERE Id_pengguna=?";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $Id_pengguna);
$stmt->execute();
$result = $stmt->get_result();
$row = $result->fetch_assoc();
$gambarLama = $row['gambar_profil'] ?? null;
$stmt->close();

// Proses upload gambar baru jika ada
$gambarBaru = $gambarLama;
if (!empty($_FILES['Gambar_Profil']['name'])) {
    $namaFile = basename($_FILES['Gambar_Profil']['name']);
    $targetPath = "../uploads/" . $namaFile;

    if (move_uploaded_file($_FILES['Gambar_Profil']['tmp_name'], $targetPath)) {
        $gambarBaru = $namaFile;
    } else {
        echo "<script>alert('Gagal mengupload gambar!'); window.history.back();</script>";
        exit();
    }
}

// Update database
if ($passwordHash) {
    $query = "UPDATE pengguna SET pengguna=?, password=?, gambar_profil=? WHERE Id_pengguna=?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("sssi", $pengguna, $passwordHash, $gambarBaru, $Id_pengguna);
} else {
    $query = "UPDATE pengguna SET pengguna=?, gambar_profil=? WHERE Id_pengguna=?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("ssi", $pengguna, $gambarBaru, $Id_pengguna);
}

if ($stmt->execute()) {
    echo "<script>alert('Data pengguna berhasil diubah!'); window.location.href = 'pengguna.php';</script>";
} else {
    echo "<script>alert('Gagal mengubah data pengguna: " . $conn->error . "'); window.history.back();</script>";
}

$stmt->close();
$conn->close();
?>