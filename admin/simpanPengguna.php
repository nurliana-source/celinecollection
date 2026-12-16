<?php
include "../koneksi.php";
error_reporting(E_ALL);
ini_set('display_errors', 1);

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $pengguna = trim($_POST["pengguna"]);
    $password = password_hash(trim($_POST["password"]), PASSWORD_DEFAULT);
    $role     = isset($_POST["role"]) ? $_POST["role"] : "user"; // default user
    $gambar   = "default.png"; // fallback default

    // Validasi dan upload gambar profil
    if (isset($_FILES["Gambar_Profil"]) && $_FILES["Gambar_Profil"]["error"] === UPLOAD_ERR_OK) {
        $namaFile = basename($_FILES["Gambar_Profil"]["name"]);
        $ext = strtolower(pathinfo($namaFile, PATHINFO_EXTENSION));

        // Validasi ekstensi
        $allowedExt = ['jpg','jpeg','png'];
        if (!in_array($ext, $allowedExt)) {
            echo "<script>alert('Format gambar tidak valid. Hanya JPG/PNG.'); window.history.back();</script>";
            exit();
        }

        // Buat nama unik
        $namaUnik = uniqid("profil_", true) . "." . $ext;
        $targetDir  = "../uploads/";
        $targetFile = $targetDir . $namaUnik;

        if (!file_exists($targetDir)) {
            mkdir($targetDir, 0755, true);
        }

        if (move_uploaded_file($_FILES["Gambar_Profil"]["tmp_name"], $targetFile)) {
            $gambar = $namaUnik; // simpan nama file saja
        } else {
            echo "<script>alert('Gagal mengupload gambar.'); window.history.back();</script>";
            exit();
        }
    }

    // Simpan data ke database
    $stmt = $conn->prepare("INSERT INTO pengguna (pengguna, password, Gambar_Profil, role) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $pengguna, $password, $gambar, $role);

    if ($stmt->execute()) {
        echo "<script>alert('✅ Data pengguna berhasil disimpan!'); window.location='pengguna.php';</script>";
    } else {
        echo "<script>alert('❌ Gagal menyimpan data: " . $stmt->error . "'); window.history.back();</script>";
    }

    $stmt->close();
    $conn->close();
} else {
    echo "<script>alert('Metode pengiriman tidak valid.'); window.history.back();</script>";
}
?>