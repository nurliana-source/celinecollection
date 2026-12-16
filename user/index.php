<?php
session_start();
include "../koneksi.php";

// Validasi role user
if (!isset($_SESSION["Id_pengguna"]) || $_SESSION["role"] !== "user") {
    header("Location: ../login.php");
    exit;
}

$limit  = 5;
$page   = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = ($page - 1) * $limit;

$query  = "SELECT * FROM produk LIMIT $limit OFFSET $offset";
$result = mysqli_query($conn, $query);

// Hitung total item di keranjang
$totalItem = 0;
if (!empty($_SESSION['cart'])) {
    foreach ($_SESSION['cart'] as $item) {
        $totalItem += $item['jumlah'];
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Toko Baju Anak</title>
    <link rel="stylesheet" href="styles.css" />
    <style>
        body {
            font-family: Verdana, sans-serif;
            background-color: #fcfbfb;
            margin: 0;
            padding: 0;
            color: #333;
        }
        h1 {
            text-align: center;
            font-size: 24px;
            margin: 20px 0;
            background: linear-gradient(90deg, #FF69B4, #FFB6C1);
            padding: 10px;
            border-radius: 10px;
            color: #8d19da;
        }
        .logout-top {
            position: absolute;
            top: 20px;
            right: 20px;
            z-index: 1000;
        }
        .logout-button {
            background-color: white;
            color: #38b6ff;
            text-decoration: none;
            padding: 10px 20px;
            border-radius: 30px;
            font-weight: bold;
            box-shadow: 0 2px 6px rgba(0,0,0,0.1);
            transition: all 0.3s ease;
        }
        .logout-button:hover {
            background-color: #e0f4ff;
            color: #007acc;
        }
        .keranjang-icon {
            position: fixed;
            top: 20px;
            left: 20px;
            z-index: 1000;
            font-weight: bold;
        }
        .produk-container {
            display: flex;
            justify-content: center;
            flex-wrap: wrap;
            gap: 30px;
            margin: 20px;
        }
        .produk {
            background-color: #fff;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
            padding: 15px;
            width: 250px;
            text-align: center;
        }
        .produk img {
            width: 100%;
            border-radius: 8px;
        }
        .produk-info h3 {
            margin: 10px 0 5px;
            color: #8d19da;
        }
        form {
            margin-top: 10px;
        }
        form input[type="number"] {
            width: 60px;
            margin-bottom: 8px;
        }
        form button {
            border: none;
            padding: 8px 12px;
            border-radius: 20px;
            cursor: pointer;
            font-weight: bold;
            font-size: 13px;
        }
        .keranjang-btn {
            background-color: #20d1f1;
            color: #fff;
            margin-right: 5px;
        }
        .beli-btn {
            background-color: #ff69b4;
            color: #fff;
        }
        .promo {
            text-align: center;
            margin: 40px 20px;
            background-color: #ffe6f0;
            padding: 20px;
            border-radius: 10px;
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

<!-- Banner + Menu -->
<?php include 'menu.php'; ?>

<!-- Ikon Keranjang -->
<div class="keranjang-icon">
    <a href="keranjang.php" class="logout-button">🛒 (<?= $totalItem ?>)</a>
</div>

<main>
    <h1>🌸 Selamat Datang di Toko Baju Anak 🌸</h1>
    <p style="text-align:center;">Temukan koleksi pakaian anak terbaru, rekomendasi terbaik, dan promo menarik!</p>

    <?php if (isset($_SESSION['Id_pengguna'])): ?>
        <div class="logout-top">
            <!-- Perbaikan: arahkan ke logout.php di root -->
            <a href="../logout.php" class="logout-button">Logout</a>
        </div>
    <?php endif; ?>

    <!-- Produk Dinamis -->
    <section class="produk-terbaru">
        <h2 style="text-align:center;">🛍️ Produk Terbaru</h2>
        <div class="produk-container">
            <?php
            if ($result && mysqli_num_rows($result) > 0) {
                while ($row = mysqli_fetch_assoc($result)) {
                    echo '<div class="produk">';
                    echo '<img src="../uploads/' . htmlspecialchars($row["gambar"]) . '" alt="' . htmlspecialchars($row["nama_barang"]) . '" />';
                    echo '<div class="produk-info">';
                    echo '<h3>' . htmlspecialchars($row["nama_barang"]) . '</h3>';
                    echo '<p>' . htmlspecialchars($row["deskripsi"]) . '</p>';
                    echo '<p><strong>Harga:</strong> Rp ' . number_format($row["harga"], 0, ',', '.') . '</p>';
                    echo '<p><em>Stok tersedia: ' . intval($row["stok"]) . ' pcs</em></p>';

                    // Tombol keranjang
                    echo '<form method="post" action="aksiBelanja.php">';
                    echo '<input type="hidden" name="kode_barang" value="' . htmlspecialchars($row["kode_barang"]) . '">';
                    echo '<label for="jumlah">Jumlah:</label><br>';
                    echo '<input type="number" name="jumlah" value="1" min="1" max="' . intval($row["stok"]) . '" required><br>';
                    echo '<button type="submit" name="keranjang" class="keranjang-btn">🛒 Keranjang</button>';
                    echo '</form>';

                    // Tombol beli langsung
                    echo '<form method="post" action="cekout.php">';
                    echo '<input type="hidden" name="kode_barang" value="' . htmlspecialchars($row["kode_barang"]) . '">';
                    echo '<input type="hidden" name="jumlah" value="1">';
                    echo '<button type="submit" name="beliLangsung" class="beli-btn">💳 Beli Langsung</button>';
                    echo '</form>';

                    echo '</div></div>';
                }
            } else {
                echo "<p style='text-align:center;'>Produk tidak ditemukan.</p>";
            }
            ?>
        </div>
    </section>

    <!-- Paging -->
    <div style="text-align:center; margin:20px;">
        <?php
        $total = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM produk"))['total'];
        $totalPages = ceil($total / $limit);
        for ($i = 1; $i <= $totalPages; $i++) {
            if ($i == $page) {
                echo "<strong>[$i]</strong> ";
            } else {
                echo "<a href='?page=$i' style='margin:0 5px;'>$i</a>";
            }
        }
        ?>
    </div>

    <!-- Promo -->
    <section class="promo">
        <h2>🔥 Promo Spesial 🔥</h2>
        <p>Dapatkan diskon hingga <strong>30%</strong> untuk produk pilihan! 🛒</p>
    </section>
</main>

<footer>
    <?php include 'footer.php'; ?>
</footer>

</body>
</html>