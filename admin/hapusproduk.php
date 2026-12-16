<?php
include "../koneksi.php";

if (isset($_GET['kode_barang']) && ctype_alnum($_GET['kode_barang'])) {
    $kode_barang = $_GET['kode_barang'];

    // Cek apakah produk ada di database sebelum dihapus
    $stmt = $conn->prepare("SELECT * FROM produk WHERE kode_barang = ?");
    $stmt->bind_param("s", $kode_barang);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        // Hapus data produk
        $stmt = $conn->prepare("DELETE FROM produk WHERE kode_barang = ?");
        $stmt->bind_param("s", $kode_barang);

        if ($stmt->execute()) {
            echo "<script>alert('Produk berhasil dihapus!'); window.location.href='produk.php';</script>";
        } else {
            echo "❌ Error saat menghapus: " . $stmt->error;
        }
    } else {
        echo "<script>alert('Produk tidak ditemukan!'); window.location.href='produk.php';</script>";
    }
} else {
    echo "<script>alert('Kode barang tidak valid!'); window.location.href='produk.php';</script>";
}
?>