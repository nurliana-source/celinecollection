<?php
session_start();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Keranjang Belanja</title>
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
            margin: 30px 0 10px;
            color: #8d19da;
            font-size: 24px;
        }

        .keranjang-container {
            width: 80%;
            margin: 0 auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }

        th, td {
            border: 1px solid #ccc;
            padding: 12px;
            text-align: center;
        }

        th {
            background-color: #f0f0f0;
        }

        .total-row td {
            font-weight: bold;
            background-color: #f8f8f8;
        }

        .action-buttons {
            text-align: center;
            margin-bottom: 30px;
        }

        .action-buttons a {
            background-color: #38b6ff;
            color: white;
            padding: 10px 18px;
            border-radius: 20px;
            text-decoration: none;
            margin: 0 10px;
            display: inline-block;
        }

        .action-buttons a:hover {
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

<h1>🧺 Keranjang Belanja Kamu</h1>

<div class="keranjang-container">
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
                $subtotal = $item['harga'] * $item['jumlah'];
                $total += $subtotal;
                echo "<tr>
                    <td>{$item['nama']}</td>
                    <td>Rp " . number_format($item['harga']) . "</td>
                    <td>{$item['jumlah']}</td>
                    <td>Rp " . number_format($subtotal) . "</td>
                </tr>";
            }
            echo "<tr class='total-row'><td colspan='3'>Total</td><td>Rp " . number_format($total) . "</td></tr>";
        } else {
            echo "<tr><td colspan='4'>Keranjang kamu masih kosong 🛒</td></tr>";
        }
        ?>
    </table>

    <div class="action-buttons">
        <a href="index.php">⬅️ Lanjut Belanja</a>
        <a href="cekout.php">🧾 Checkout</a>
    </div>
</div>

<footer>
    <?php include 'footer.php'; ?>
</footer>

</body>
</html>