<?php
include "../koneksi.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $kode_barang = $_POST["kode_barang"];
    $kategori    = $_POST["kategori"];
    $nama_barang = $_POST["nama_barang"];
    $harga       = $_POST["harga"];
    $stok        = $_POST["stok"];
    $deskripsi   = $_POST["deskripsi"];
    $gambar      = $_FILES["gambar"]["name"];
    $temp_name   = $_FILES["gambar"]["tmp_name"];

    // Path upload harus naik satu folder dari /admin
    $upload_dir  = "../uploads/";
    $target_file = $upload_dir . basename($gambar);

    if (!empty($gambar) && move_uploaded_file($temp_name, $target_file)) {
        $query = "INSERT INTO produk (kode_barang, kategori, nama_barang, harga, stok, deskripsi, gambar) 
                  VALUES ('$kode_barang', '$kategori', '$nama_barang', '$harga', '$stok', '$deskripsi', '$gambar')";

        if (mysqli_query($conn, $query)) {
            echo "<script>alert('✅ Data barang berhasil disimpan!'); window.location='index.php';</script>";
        } else {
            echo "❌ Error saat menyimpan data: " . mysqli_error($conn);
        }
    } else {
        echo "❌ Gagal mengupload gambar.";
    }
} else {
    echo "❌ Metode pengiriman data tidak valid.";
}
?>