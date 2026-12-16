<?php
session_start();
include "../koneksi.php"; // ✅ koneksi benar, naik satu folder dari /admin

// Validasi role admin
if (!isset($_SESSION["Id_pengguna"]) || $_SESSION["role"] !== "admin") {
    header("Location: ../login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="styles.css" type="text/css" />
    <title>Daftar Produk</title>
    <style>
        body {
            font-family: Verdana, sans-serif;
            background-color: #fcfbfb;
            color: #333;
            margin: 0;
            padding: 0px;
            text-align: center;
        }

        h1 {
            font-size: 24px;
            font-weight: bold;
            color: #8d19da;
            background: linear-gradient(90deg, #FF69B4, #FFB6C1);
            padding: 10px;
            border-radius: 10px;
            margin-bottom: 30px;
        }

        .search-form {
            display: flex;
            justify-content: center;
            gap: 10px;
            margin-bottom: 30px;
        }

        .search-form input {
            width: 250px;
            padding: 10px;
            border: 2px solid #ff5c5c;
            border-radius: 5px;
            font-size: 16px;
        }

        .search-form input:focus {
            border-color: #e04e4e;
            outline: none;
            box-shadow: 0 0 8px rgba(255, 92, 92, 0.5);
        }

        .search-form button {
            background-color: #ff5c5c;
            color: white;
            border: none;
            padding: 10px 15px;
            font-size: 16px;
            border-radius: 5px;
            cursor: pointer;
        }

        .search-form button:hover {
            background-color: #e04e4e;
        }

        .produk-container {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 30px;
        }

        .produk-card {
            background: #fff;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
            padding: 15px;
            width: 250px;
            text-align: center;
        }

        .produk-card img {
            width: 100%;
            height: 160px;
            object-fit: contain;
            border-radius: 8px;
            background-color: #fff;
            margin-bottom: 10px;
        }

        .produk-card h3 {
            margin: 10px 0 5px;
            color: #333;
        }

        .produk-card p {
            font-size: 14px;
            margin: 4px 0;
        }

        .produk-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0,0,0,0.12);
        }


        .produk-card p strong {
            color: #007acc;
        }

        .action-buttons {
            margin-top: 10px;
        }

        .action-buttons a {
            display: inline-block;
            margin: 5px;
            padding: 8px 12px;
            background-color: #ff5c5c;
            color: white;
            border-radius: 5px;
            text-decoration: none;
            font-size: 14px;
        }

        .action-buttons a:hover {
            background-color: #e04e4e;
        }

        footer {
            background-color: #38b6ff;
            color: white;
            text-align: center;
            padding: 15px;
            font-size: 14px;
        }
    </style>
</head>
<body>

<?php include 'menu.php'; ?>

<h1>Daftar Produk</h1>

<!-- Form Pencarian -->
<form method="GET" action="" class="search-form">
    <input type="text" name="search" placeholder="Cari produk..." required>
    <button type="submit">🔍 Cari</button>
</form>

<div class="produk-container">
    <?php
    $query = "SELECT * FROM produk";
    if (isset($_GET['search'])) {
        $search = mysqli_real_escape_string($conn, $_GET['search']);
        $query .= " WHERE nama_barang LIKE '%$search%'";
    }

    $result = mysqli_query($conn, $query);

    if (mysqli_num_rows($result) > 0) {
        while ($row = mysqli_fetch_assoc($result)) {
            echo '<div class="produk-card">';
            echo '<img src="../uploads/' . htmlspecialchars($row["gambar"]) . '" alt="' . htmlspecialchars($row["nama_barang"]) . '" />';
            echo '<h3>' . htmlspecialchars($row["nama_barang"]) . '</h3>';
            echo '<p><strong>Kategori:</strong> ' . htmlspecialchars($row["kategori"]) . '</p>';
            echo '<p><strong>Harga:</strong> Rp ' . number_format($row["harga"], 0, ',', '.') . '</p>';
            echo '<p>' . htmlspecialchars($row["deskripsi"]) . '</p>';
            echo '<div class="action-buttons">';
            echo '<a href="ubahProduk.php?kode_barang=' . urlencode($row["kode_barang"]) . '">Edit</a>';
            echo '<a href="hapusproduk.php?kode_barang=' . urlencode($row["kode_barang"]) . '" onclick="return confirm(\'Apakah Anda yakin ingin menghapus produk ini?\')">Hapus</a>';
            echo '</div>';
            echo '</div>';
        }
    } else {
        echo "<p>Tidak ada produk tersedia.</p>";
    }
    ?>
</div>

<footer>
    <?php include 'footer.php'; ?>
</footer>

</body>
</html>