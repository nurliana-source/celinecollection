<?php
session_start();
include "../koneksi.php"; // path benar ke file koneksi

// Pastikan session cart ada
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// Ambil data dari form
$kode_barang = $_POST['kode_barang'] ?? '';
$jumlah      = intval($_POST['jumlah'] ?? 1);

// Cek data produk
$stmt = $conn->prepare("SELECT * FROM produk WHERE kode_barang = ?");
$stmt->bind_param("s", $kode_barang);
$stmt->execute();
$result = $stmt->get_result();

if ($result && $row = $result->fetch_assoc()) {
    $stok_tersedia = intval($row['stok']);

    if ($stok_tersedia >= $jumlah && $jumlah > 0) {
        // Data item
        $item = [
            'nama'   => $row['nama_barang'],
            'harga'  => $row['harga'],
            'jumlah' => $jumlah
        ];

        // Jika klik "Masukkan ke Keranjang"
        if (isset($_POST['keranjang'])) {
            if (isset($_SESSION['cart'][$kode_barang])) {
                $_SESSION['cart'][$kode_barang]['jumlah'] += $jumlah;
            } else {
                $_SESSION['cart'][$kode_barang] = $item;
            }
            echo "<script>alert('✅ Produk berhasil ditambahkan ke keranjang!'); window.location.href='keranjang.php';</script>";
            exit;
        }

        // Jika klik "Beli Langsung"
        if (isset($_POST['beliLangsung'])) {
            $_SESSION['cart'] = [$kode_barang => $item]; // timpa keranjang dengan 1 produk
            header("Location: cekout.php");
            exit;
        }

    } else {
        echo "<script>alert('❌ Jumlah melebihi stok tersedia atau tidak valid!'); window.location.href='index.php';</script>";
        exit;
    }
} else {
    echo "<script>alert('❌ Produk tidak ditemukan!'); window.location.href='index.php';</script>";
}
?>