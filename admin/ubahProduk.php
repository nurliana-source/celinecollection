<?php
include "../koneksi.php";
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Validasi parameter kode_barang
if (!isset($_GET['kode_barang']) || !ctype_alnum($_GET['kode_barang'])) {
    echo "<script>alert('Kode barang tidak valid!'); window.location.href = 'produk.php';</script>";
    exit();
}

$kode_barang = $_GET['kode_barang'];

$query = "SELECT * FROM produk WHERE kode_barang = ?";
$stmt = $conn->prepare($query);

if ($stmt) {
    $stmt->bind_param("s", $kode_barang);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result && $result->num_rows > 0) {
        $row = $result->fetch_assoc();
    } else {
        echo "<script>alert('Produk tidak ditemukan!'); window.location.href = 'produk.php';</script>";
        exit();
    }

    $stmt->close();
} else {
    die("<script>alert('Query gagal: " . $conn->error . "'); window.history.back();</script>");
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ubah Produk</title>
    <link rel="stylesheet" href="styles.css" type="text/css" />
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f9;
            margin: 0;
            padding: 0;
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
            max-width: 400px;
            box-sizing: border-box;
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
        textarea,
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
            background-color: #38b6ff;
            color: white;
            padding: 8px;
            border: none;
            border-radius: 4px;
            font-size: 14px;
            cursor: pointer;
            margin-top: 10px;
        }

        input[type="submit"]:hover {
            background-color: #2980b9;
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
        <h1>Form Ubah Produk</h1>
 <form action="updateProduk.php" method="post" enctype="multipart/form-data">
    <input type="hidden" name="kode_barang" value="<?= htmlspecialchars($row['kode_barang']) ?>">

    <label for="nama_barang">Nama Barang:</label>
    <input type="text" name="nama_barang" id="nama_barang" value="<?= htmlspecialchars($row['nama_barang']) ?>" required>

    <label for="kategori">Kategori:</label>
    <input type="text" name="kategori" id="kategori" value="<?= htmlspecialchars($row['kategori']) ?>" required>

    <label for="harga">Harga:</label>
    <input type="number" name="harga" id="harga" value="<?= htmlspecialchars($row['harga']) ?>" required>

    <label for="stok">Stok:</label>
    <input type="number" name="stok" id="stok" value="<?= htmlspecialchars($row['stok']) ?>" min="0" required>

    <label for="deskripsi">Deskripsi:</label>
    <textarea name="deskripsi" id="deskripsi" rows="4"><?= htmlspecialchars($row['deskripsi']) ?></textarea>

    <label for="gambar">Gambar Produk:</label>
    <input type="file" name="gambar" id="gambar" accept="image/*">
   <p>Gambar saat ini: 
   <?php if (!empty($row['gambar'])): ?>
       <img src="../uploads/<?= htmlspecialchars($row['gambar']) ?>" width="100">
   <?php else: ?>
       <em>Tidak ada gambar</em>
   <?php endif; ?>
</p>

    <input type="submit" value="Ubah Produk">
</form>

    </div>
</div>

<footer>
    <?php include 'footer.php'; ?>
</footer>

</body>
</html>