<?php
include "../koneksi.php";
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Input Data Barang</title>
    <link rel="stylesheet" href="styles.css" type="text/css" />
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f9;
            margin: 0; padding: 0;
        }

        .form-container {
            display: flex;
            justify-content: center;
            align-items: center;
            margin: 40px 0;
        }

        .form-card {
            background-color: #fff;
            padding: 25px;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            width: 100%;
            max-width: 380px;
            margin: 50px auto 80px auto;
        }

        h1 {
            font-size: 22px;
            text-align: center;
            color: #333;
            margin-bottom: 30px;
        }

        label {
            display: block;
            margin-bottom: 6px;
            font-weight: bold;
            font-size: 15px;
            color: #333;
        }

        input[type="text"],
        input[type="number"],
        input[type="file"] {
            width: 100%;
            max-width: 300px;
            padding: 7px;
            margin-bottom: 12px;
            border: 1px solid #ccc;
            border-radius: 4px;
            font-size: 14px;
        }

        input[type="submit"] {
            width: 100%;
            max-width: 300px;
            background-color: #dbd3ca;
            color: black;
            padding: 8px;
            border: none;
            border-radius: 4px;
            font-size: 14px;
            cursor: pointer;
            margin-top: 10px;
        }

        input[type="submit"]:hover {
            background-color: #c3bab0;
        }

        footer {
            margin-top: 40px;
            text-align: center;
            padding: 20px;
            font-size: 14px;
            color: #777;
        }
    </style>
</head>
<body>

<?php include 'menu.php'; ?>

<div class="form-container">
    <div class="form-card">
        <h1>Form Tambah Produk</h1>
        <form action="simpanProduk.php" method="post" enctype="multipart/form-data">

            <label for="kode_barang">Kode Barang:</label>
            <input type="text" name="kode_barang" id="kode_barang" required>

            <label for="kategori">Kategori:</label>
            <input type="text" name="kategori" id="kategori" required>

            <label for="nama_barang">Nama Barang:</label>
            <input type="text" name="nama_barang" id="nama_barang" required>

            <label for="harga">Harga:</label>
            <input type="number" name="harga" id="harga" required>

            <label for="stok">Stok:</label>
            <input type="number" name="stok" id="stok" min="0" required>

            <label for="deskripsi">Deskripsi:</label>
            <input type="text" name="deskripsi" id="deskripsi" required>

            <label for="gambar">Gambar:</label>
            <input type="file" name="gambar" id="gambar" accept="image/*" required>

            <input type="submit" value="Simpan">
        </form>
    </div>
</div>

<footer>
    <?php include 'footer.php'; ?>
</footer>

</body>
</html>