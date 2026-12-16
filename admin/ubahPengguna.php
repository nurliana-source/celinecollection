<?php
include "../koneksi.php";


// Aktifkan debugging untuk menangkap error jika terjadi masalah
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Cek apakah ID Pengguna dikirim melalui GET dan valid
if (!isset($_GET['Id_pengguna']) || !ctype_digit($_GET['Id_pengguna'])) {
    echo "<script>alert('ID Pengguna tidak valid!'); window.location.href = 'pengguna.php';</script>";
    exit();
}

$Id_pengguna = $_GET['Id_pengguna'];

// Gunakan prepared statement untuk keamanan
$query = "SELECT * FROM pengguna WHERE Id_pengguna = ?";
$stmt = $conn->prepare($query);

if ($stmt) {
    $stmt->bind_param("i", $Id_pengguna);
    $stmt->execute();
    $result = $stmt->get_result();

    // Pastikan pengguna ditemukan sebelum mengambil data
    if ($result && $result->num_rows > 0) {
        $row = $result->fetch_assoc();
    } else {
        echo "<script>alert('Pengguna tidak ditemukan!'); window.location.href = 'pengguna.php';</script>";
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
    <title>Ubah Data Pengguna</title>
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
            max-width: 380px;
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

        input[type="text"], input[type="password"], input[type="file"] {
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
        <h1>Form Ubah Pengguna</h1>
        <form action="updatePengguna.php" method="post" enctype="multipart/form-data">
            <input type="hidden" name="Id_pengguna" value="<?= htmlspecialchars($row['Id_pengguna'] ?? '', ENT_QUOTES, 'UTF-8') ?>">

            <label for="pengguna">Nama Pengguna:</label>
            <input type="text" name="pengguna" id="pengguna" value="<?= htmlspecialchars($row['pengguna'] ?? '', ENT_QUOTES, 'UTF-8') ?>" required>

            <label for="password">Password Baru:</label>
            <input type="password" name="password" id="password">

            <label for="Gambar_Profil">Gambar Profil:</label>
            <input type="file" name="Gambar_Profil" id="Gambar_Profil" accept="image/*">
            <p>Gambar saat ini: <img src="../uploads/<?= htmlspecialchars($row['Gambar_Profil'] ?? 'default.png', ENT_QUOTES, 'UTF-8') ?>" width="100"></p>

            <input type="submit" value="Ubah Pengguna">
        </form>
    </div>
</div>

<footer>
    <?php include 'footer.php'; ?>
</footer>

</body>
</html>