<?php
session_start();
include "../koneksi.php"; // path benar ke file koneksi

if (!empty($_SESSION['cart'])) {
    foreach ($_SESSION['cart'] as $kode => $item) {
        $jumlahBeli = $item['jumlah'];
        $nama       = $item['nama'];
        $harga      = $item['harga'];
        $subtotal   = $harga * $jumlahBeli;

        $updateStok = $conn->prepare("UPDATE produk SET stok = stok - ? WHERE kode_barang = ?");
        $updateStok->bind_param("is", $jumlahBeli, $kode);
        $updateStok->execute();

        $simpanTransaksi = $conn->prepare("INSERT INTO transaksi (kode_barang, nama_barang, harga, jumlah, total) VALUES (?, ?, ?, ?, ?)");
        $simpanTransaksi->bind_param("ssiii", $kode, $nama, $harga, $jumlahBeli, $subtotal);
        $simpanTransaksi->execute();
    }

    $_SESSION['struk'] = $_SESSION['cart'];
    unset($_SESSION['cart']);
    $pesan = "✅ Transaksi berhasil disimpan!";
} else {
    $pesan = "⚠️ Keranjang kosong. Tidak ada transaksi.";
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Transaksi Selesai</title>
    <link rel="stylesheet" href="styles.css">
    <style>
        body {
            font-family: Verdana;
            background-color: #fcfbfb;
            text-align: center;
            padding: 50px 20px;
            color: #333;
        }
        .container {
            background-color: #fff;
            border-radius: 12px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
            padding: 30px;
            max-width: 650px;
            margin: 0 auto;
        }
        table {
            width: 100%;
            margin-top: 20px;
            border-collapse: collapse;
        }
        th, td {
            border: 1px solid #ccc;
            padding: 8px;
            font-size: 14px;
        }
        th {
            background-color: #f0f0f0;
        }
        .button {
            margin-top: 20px;
            background-color: #38b6ff;
            color: white;
            padding: 10px 20px;
            border-radius: 30px;
            text-decoration: none;
            font-weight: bold;
            display: inline-block;
            margin-right: 10px;
        }
        .button:hover {
            background-color: #007acc;
        }
    </style>
</head>
<body>

<?php include 'menu.php'; ?>

<div class="container">
    <h1>🎉 Transaksi Selesai</h1>
    <p><?= $pesan ?></p>

    <?php if (!empty($_SESSION['struk'])): ?>
        <h3>🧾 Struk Pembelian</h3>
        <table>
            <tr>
                <th>Nama</th>
                <th>Jumlah</th>
                <th>Harga</th>
                <th>Subtotal</th>
            </tr>
            <?php
            $total = 0;
            foreach ($_SESSION['struk'] as $item) {
                $sub = $item['harga'] * $item['jumlah'];
                $total += $sub;
                echo "<tr>
                        <td>{$item['nama']}</td>
                        <td>{$item['jumlah']}</td>
                        <td>Rp " . number_format($item['harga']) . "</td>
                        <td>Rp " . number_format($sub) . "</td>
                      </tr>";
            }
            echo "<tr><td colspan='3'><strong>Total</strong></td><td><strong>Rp " . number_format($total) . "</strong></td></tr>";
            ?>
        </table>

        <a href="index.php" class="button">⬅️ Kembali ke Beranda</a>
        <a href="cetak-struk.php" class="button" target="_blank">🖨️ Cetak Struk</a>
    <?php else: ?>
        <a href="index.php" class="button">⬅️ Kembali ke Beranda</a>
    <?php endif; ?>
</div>

<footer>
    <?php include 'footer.php'; ?>
</footer>

</body>
</html>