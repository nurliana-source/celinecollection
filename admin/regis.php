<?php
include "koneksi.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $pengguna = trim($_POST["pengguna"]);
    $password = password_hash(trim($_POST["password"]), PASSWORD_BCRYPT);
    $gambar_profil = $_FILES["gambar_profil"]["name"];
    $temp_name = $_FILES["gambar_profil"]["tmp_name"];
    $upload_dir = "uploads/";

    // Validasi ekstensi file
    $allowed_types = ['image/jpeg', 'image/png', 'image/gif'];
    if (!empty($gambar_profil) && !in_array($_FILES["gambar_profil"]["type"], $allowed_types)) {
        echo "<script>alert('Hanya file gambar (JPG, PNG, GIF) yang diperbolehkan!'); window.history.back();</script>";
        exit;
    }

    // Cek apakah nama pengguna sudah ada
    $cek_stmt = $conn->prepare("SELECT pengguna FROM pengguna WHERE pengguna = ?");
    $cek_stmt->bind_param("s", $pengguna);
    $cek_stmt->execute();
    $cek_stmt->store_result();

    if ($cek_stmt->num_rows > 0) {
        echo "<script>alert('Nama pengguna sudah digunakan!'); window.history.back();</script>";
        $cek_stmt->close();
        $conn->close();
        exit;
    }
    $cek_stmt->close();

    // Proses upload gambar jika ada
    $nama_file_simpan = null;
    if (!empty($gambar_profil)) {
        $ext = pathinfo($gambar_profil, PATHINFO_EXTENSION);
        $nama_file_simpan = uniqid("profil_", true) . "." . $ext;
        $target_file = $upload_dir . $nama_file_simpan;

        if (!move_uploaded_file($temp_name, $target_file)) {
            echo "<script>alert('Gagal mengupload gambar!'); window.history.back();</script>";
            exit;
        }
    }

    // Simpan data ke database
    $query = "INSERT INTO pengguna (pengguna, password, gambar_profil) VALUES (?, ?, ?)";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("sss", $pengguna, $password, $nama_file_simpan);

    if ($stmt->execute()) {
        echo "<script>alert('Pendaftaran berhasil! Silakan login.'); window.location.href='login.php';</script>";
    } else {
        echo "<script>alert('Gagal mendaftar!'); window.history.back();</script>";
    }

    $stmt->close();
    $conn->close();
}
?>