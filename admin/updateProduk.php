<?php
include "../koneksi.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $kode_barang = $_POST["kode_barang"];
    $kategori = $_POST["kategori"];
    $nama_barang = $_POST["nama_barang"];
    $harga = $_POST["harga"];
    $stok = $_POST["stok"]; // ✅ tambahan baru
    $deskripsi = $_POST["deskripsi"];
    $gambar_baru = $_FILES["gambar"]["name"];
    $temp_name = $_FILES["gambar"]["tmp_name"];

    if (!empty($gambar_baru)) {
        $upload_dir = "uploads/";
        $target_file = $upload_dir . basename($gambar_baru);

        if (move_uploaded_file($temp_name, $target_file)) {
            $query = "UPDATE produk 
                      SET kategori='$kategori', nama_barang='$nama_barang',
                          harga='$harga', stok='$stok', deskripsi='$deskripsi', gambar='$gambar_baru'
                      WHERE kode_barang='$kode_barang'";
        } else {
            echo "<script>alert('Gagal mengupload gambar!'); 
            window.location.href = 'ubahProduk.php?kode_barang=$kode_barang';</script>";
            exit;
        }
    } else {
        $query = "UPDATE produk 
                  SET kategori='$kategori', nama_barang='$nama_barang',
                      harga='$harga', stok='$stok', deskripsi='$deskripsi'
                  WHERE kode_barang='$kode_barang'";
    }

    if (mysqli_query($conn, $query)) {
        echo "<script>alert('Produk berhasil diperbarui!'); window.location.href = 'produk.php';</script>";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
} else {
    echo "Metode pengiriman data tidak valid.";
}
?>