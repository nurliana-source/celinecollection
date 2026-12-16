<?php
session_start();
include "koneksi.php";

// Ambil data produk dari database
$produk = [];
$result = $conn->query("SELECT * FROM produk");
if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $produk[] = $row;
    }
}
$conn->close();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Celine Collection - Toko Pakaian Anak</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <style>
        body {
            margin: 0;
            font-family: 'Segoe UI', sans-serif;
            background-color: #f4faff;
            color: #333;
        }
        .banner-img {
            width: 100%;
            max-height: 300px;
            overflow: hidden;
            position: relative;
            background: linear-gradient(to right, #38b6ff, #4fc3f7);
        }
        .banner-img img {
            width: 100%;
            height: auto;
            display: block;
            opacity: 0.95;
        }
        .login-button {
            position: absolute;
            top: 20px;
            right: 20px;
            background-color: white;
            color: #38b6ff;
            text-decoration: none;
            padding: 10px 20px;
            border-radius: 30px;
            font-weight: bold;
            box-shadow: 0 2px 6px rgba(0,0,0,0.1);
            transition: all 0.3s ease;
            z-index: 10;
        }
        .login-button:hover {
            background-color: #e0f4ff;
            color: #007acc;
        }
        .container {
            max-width: 1100px;
            margin: 40px auto;
            padding: 0 20px;
        }
        h2 {
            text-align: center;
            font-size: 28px;
            color: #007acc;
            margin-bottom: 30px;
        }
        .slideshow {
            position: relative;
            width: 100%;
            max-width: 1000px;
            margin: 0 auto 40px;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
            background-color: #fff;
        }
        .slide { display: none; width: 100%; }
        .slide img {
            width: 100%;
            height: 350px;
            object-fit: contain;
            background-color: #fff;
        }
        .grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            gap: 25px;
        }
        .card {
            background: white;
            border-radius: 10px;
            box-shadow: 0 6px 12px rgba(0,0,0,0.08);
            padding: 20px;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        .card:hover {
            transform: translateY(-6px);
            box-shadow: 0 10px 20px rgba(0,0,0,0.12);
        }
        .card img {
            width: 100%;
            height: 160px;
            object-fit: contain;
            background-color: #fff;
            border-radius: 8px;
            margin-bottom: 15px;
        }
        .card h3 { margin: 10px 0 5px; font-size: 20px; color: #333; }
        .card p { font-size: 14px; color: #555; margin: 4px 0; }
        .card p strong { color: #007acc; }
        .footer {
            text-align: center;
            padding: 25px;
            color: #666;
            font-size: 14px;
            background-color: #eaf6ff;
            margin-top: 60px;
        }
    </style>
</head>
<body>

<!-- Banner -->
<div class="banner-img">
    <img src="uploads/CELINE COLLECTION.jpg" alt="Banner Celine Collection" />
    <?php if (!isset($_SESSION['Id_pengguna'])): ?>
        <a href="login.php" class="login-button">Login</a>
    <?php else: ?>
        <a href="logout.php" class="login-button">Login</a>
    <?php endif; ?>
</div>

<!-- Slideshow Produk -->
<?php if (!empty($produk)): ?>
<div class="slideshow">
    <?php foreach ($produk as $p): ?>
        <?php if (!empty($p["gambar"])): ?>
            <div class="slide">
                <img src="uploads/<?= htmlspecialchars($p["gambar"]) ?>" alt="<?= htmlspecialchars($p["nama_barang"]) ?>" />
            </div>
        <?php endif; ?>
    <?php endforeach; ?>
</div>
<?php endif; ?>

<!-- Konten Produk -->
<div class="container">
    <h2>Daftar Produk</h2>
    <div class="grid">
        <?php if (!empty($produk)): ?>
            <?php foreach ($produk as $p): ?>
                <div class="card">
                    <img src="uploads/<?= htmlspecialchars($p["gambar"] ?: 'default.png') ?>" alt="<?= htmlspecialchars($p["nama_barang"]) ?>" />
                    <h3><?= htmlspecialchars($p["nama_barang"]) ?></h3>
                    <p><strong>Kategori:</strong> <?= htmlspecialchars($p["kategori"]) ?></p>
                    <p><strong>Harga:</strong> Rp <?= number_format($p["harga"], 0, ',', '.') ?></p>
                    <p><?= htmlspecialchars($p["deskripsi"]) ?></p>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p>Tidak ada produk tersedia saat ini.</p>
        <?php endif; ?>
    </div>
</div>

<!-- Footer -->
<div class="footer">
    &copy; <?= date("Y") ?> Celine Collection. All rights reserved.
</div>

<!-- Slideshow Script -->
<script>
    let slideIndex = 0;
    const slides = document.getElementsByClassName("slide");
    function showSlides() {
        for (let i = 0; i < slides.length; i++) {
            slides[i].style.display = "none";
        }
        slideIndex++;
        if (slideIndex > slides.length) { slideIndex = 1; }
        if (slides.length > 0) {
            slides[slideIndex - 1].style.display = "block";
        }
        setTimeout(showSlides, 3000);
    }
    window.onload = showSlides;
</script>

</body>
</html>