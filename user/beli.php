<?php
session_start();
include "koneksi.php";

// Ambil kode barang dari URL
$kode_barang = $_GET['kode_barang'] ?? '';

// Validasi data
if (empty($kode_barang)) {
    echo "<script>alert('Kode barang tidak ditemukan!'); window.location.href='index.php';</script>";
    exit;
}

// Ambil data produk dari database
$query = "SELECT * FROM produk WHERE kode_barang = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("s", $kode_barang);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $produk = $result->fetch_assoc();

    // Cek stok
    if ($produk['stok'] > 0) {
        // Tambahkan ke session keranjang
        $_SESSION['cart'][$kode_barang] = [
            'nama' => $produk['nama_barang'],
            'harga' => $produk['harga'],
            'jumlah' => 1
        ];

        echo "<script>alert('✅ Produk \"{$produk['nama_barang']}\" berhasil ditambahkan ke keranjang!'); window.location.href='index.php';</script>";
    } else {
        echo "<script>alert('❌ Stok produk habis!'); window.location.href='index.php';</script>";
    }
} else {
    echo "<script>alert('❌ Produk tidak ditemukan!'); window.location.href='index.php';</script>";
}
?>