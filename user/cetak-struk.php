<?php
session_start();

// Cek apakah struk tersedia
if (empty($_SESSION['struk'])) {
    echo "<script>alert('Tidak ada data struk untuk dicetak.'); window.location.href = 'index.php';</script>";
    exit;
}

// Nomor transaksi
$nomorTransaksi = "TRX" . date("YmdHis") . rand(100,999);

// Nama pembeli jika login
$namaPembeli = isset($_SESSION['nama_pengguna']) ? $_SESSION['nama_pengguna'] : "Pembeli Guest";
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Struk Pembelian</title>
    <style>
        body {
            font-family: 'Courier New', monospace;
            background-color: #fff;
            color: #000;
            padding: 40px;
        }

        .struk-box {
            max-width: 600px;
            margin: auto;
            border: 1px dashed #999;
            padding: 20px;
        }

        h2, h4 {
            text-align: center;
            margin: 5px 0;
        }

        .logo {
            text-align: center;
            margin-bottom: 10px;
        }

        .logo img {
            max-height: 60px;
        }

        table {
            width: 100%;
            font-size: 14px;
            border-collapse: collapse;
            margin-top: 15px;
        }

        td, th {
            border-bottom: 1px dotted #ccc;
            padding: 8px;
            text-align: left;
        }

        .total {
            font-weight: bold;
        }

        .footer {
            margin-top: 30px;
            font-size: 13px;
        }

        .ttd {
            margin-top: 40px;
            text-align: right;
        }

        .no-print {
            margin-top: 30px;
            text-align: center;
        }

        .no-print button {
            padding: 8px 16px;
            background-color: #38b6ff;
            color: white;
            border: none;
            border-radius: 20px;
            font-weight: bold;
            cursor: pointer;
        }

        .no-print button:hover {
            background-color: #007acc;
        }

        @media print {
            .no-print {
                display: none;
            }
        }
    </style>
</head>
<body>

<div class="struk-box">
    <div class="logo">
        <img src="CELINE COLLECTION.png" alt="Toko Baju Anak">
    </div>
    <h2>🧾 Toko Baju Anak CelineCollectin</h2>
    <h4>Nomor Transaksi: <?= $nomorTransaksi ?></h4>
    <h4>Nama Pembeli: <?= htmlspecialchars($namaPembeli) ?></h4>
    <h4>Tanggal Cetak: <?= date("d-m-Y H:i:s") ?></h4>

    <table>
        <tr>
            <th>Nama Produk</th>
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
        echo "<tr class='total'>
                <td colspan='3'>Total</td>
                <td>Rp " . number_format($total) . "</td>
              </tr>";
        ?>
    </table>

    <div class="ttd">
        <p>Admin:</p>
        <p style="margin-top: 50px;">___________________________</p>
    </div>

    <div class="footer" style="text-align:center;">
        Terima kasih telah berbelanja di toko kami 💖
    </div>
</div>

<div class="no-print">
    <button onclick="window.print()">🖨️ Cetak Struk</button>
    <br><br>
    <a href="index.php">⬅️ Kembali ke Beranda</a>
</div>

<?php
// Hapus struk setelah dicetak
unset($_SESSION['struk']);
?>

</body>
</html>