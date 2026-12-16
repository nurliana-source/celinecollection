<?php
session_start();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Checkout Belanja</title>
    <link rel="stylesheet" href="styles.css" />
    <style>
        body {
            font-family: Verdana, sans-serif;
            background-color: #fcfbfb;
            margin: 0;
            padding: 0;
        }

        h1 {
            text-align: center;
            margin: 30px 0;
            color: #8d19da;
            font-size: 24px;
        }

        .checkout-container {
            width: 80%;
            margin: 0 auto;
        }

        .info {
            background-color: #f0f0f0;
            padding: 15px;
            border-radius: 10px;
            margin-bottom: 20px;
            text-align: center;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 25px;
        }

        th, td {
            border: 1px solid #ccc;
            padding: 10px;
            text-align: center;
        }

        th {
            background-color: #eaeaea;
        }

        .total-row td {
            font-weight: bold;
            background-color: #f8f8f8;
        }

        .checkout-actions {
            text-align: center;
        }

        .checkout-actions a {
            background-color: #38b6ff;
            color: white;
            padding: 10px 20px;
            border-radius: 20px;
            text-decoration: none;
            margin: 0 10px;
            display: inline-block;
        }

        .checkout-actions a:hover {
            background-color: #007acc;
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

<h1>🧾 Checkout</h1>

<div class="checkout-container">
    <div class="info">
        <p>Terima kasih telah berbelanja di Toko Baju Anak! 💖</p>
        <p>Berikut ringkasan belanja kamu:</p>
    </div>

    <table>
        <tr>
            <th>Nama Produk</th>
            <th>Harga</th>
            <th>Jumlah</th>
            <th>Subtotal</th>
        </tr>

        <?php
        $total = 0;
        if (!empty($_SESSION['cart'])) {
            foreach ($_SESSION['cart'] as $item) {
                $sub = $item['harga'] * $item['jumlah'];
                $total += $sub;
                echo "<tr>
                    <td>{$item['nama']}</td>
                    <td>Rp " . number_format($item['harga']) . "</td>
                    <td>{$item['jumlah']}</td>
                    <td>Rp " . number_format($sub) . "</td>
                </tr>";
            }
            echo "<tr class='total-row'><td colspan='3'>Total Belanja</td><td>Rp " . number_format($total) . "</td></tr>";
        } else {
            echo "<tr><td colspan='4'>Keranjang kosong. Tidak bisa checkout 🚫</td></tr>";
        }
        ?>
    </table>

    <div class="checkout-actions">
        <a href="index.php">⬅️ Kembali Belanja</a>
        <a href="selesai.php">✅ Selesai dan Simpan</a>
    </div>
</div>

<footer>
    <?php include 'footer.php'; ?>
</footer>

</body>
</html>