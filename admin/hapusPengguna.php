<?php
include "../koneksi.php";

if (isset($_GET['Id_pengguna']) && ctype_digit($_GET['Id_pengguna'])) {
    $Id_pengguna = intval($_GET['Id_pengguna']); // Mengamankan input

    // Cek apakah pengguna ada di database sebelum dihapus
    $stmt = $conn->prepare("SELECT * FROM pengguna WHERE Id_pengguna = ?");
    $stmt->bind_param("i", $Id_pengguna);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        // Hapus pengguna jika ditemukan
        $stmt = $conn->prepare("DELETE FROM pengguna WHERE Id_pengguna = ?");
        $stmt->bind_param("i", $Id_pengguna);
        if ($stmt->execute()) {
            echo "<script>alert('Pengguna berhasil dihapus!'); window.location.href='pengguna.php';</script>";
        } else {
            echo "Error: " . $stmt->error;
        }
    } else {
        echo "<script>alert('Pengguna tidak ditemukan!'); window.location.href='pengguna.php';</script>";
    }
} else {
    echo "<script>alert('ID Pengguna tidak valid!'); window.location.href='pengguna.php';</script>";
}
?>