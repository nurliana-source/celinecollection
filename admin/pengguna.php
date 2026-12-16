<?php
include "../koneksi.php";

// Periksa apakah koneksi ke database berhasil
if (!$conn) {
    die("<script>alert('Koneksi ke database gagal: " . mysqli_connect_error() . "'); window.location.href='index.php';</script>");
}

// Ambil daftar pengguna dari database dengan prepared statement
$query = "SELECT Id_pengguna, pengguna, Gambar_Profil FROM pengguna";

if (isset($_GET['search'])) {
    $search = mysqli_real_escape_string($conn, $_GET['search']);
    $query .= " WHERE pengguna LIKE '%$search%'";
}

$stmt = mysqli_prepare($conn, $query);

if ($stmt) {
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
} else {
    die("<script>alert('Query gagal: " . mysqli_error($conn) . "'); window.location.href='index.php';</script>");
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Pengguna</title>
    <link rel="stylesheet" href="styles.css" type="text/css">
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f9;
            margin: 0;
            padding: 0;
            text-align: center;
        }

        .search-form {
            display: flex;
            justify-content: center;
            gap: 10px;
            margin-bottom: 20px;
        }

        .search-form input {
            width: 250px;
            padding: 10px;
            border: 2px solid #38b6ff;
            border-radius: 5px;
            font-size: 16px;
        }

        .search-form button {
            background-color: #38b6ff;
            color: white;
            border: none;
            padding: 10px 15px;
            font-size: 16px;
            border-radius: 5px;
            cursor: pointer;
        }

        .container {
            width: 80%;
            margin: auto;
            background-color: #fff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th, td {
            padding: 10px;
            border: 1px solid #ddd;
            text-align: center;
        }

        th {
            background-color: #38b6ff;
            color: white;
        }

        .profile-img {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            object-fit: cover;
        }

        .action-buttons a {
            display: inline-block;
            margin: 5px;
            padding: 6px 10px;
            background-color: #38b6ff;
            color: white;
            border-radius: 5px;
            text-decoration: none;
            font-size: 14px;
        }

        .action-buttons a.hapus {
            background-color: #ff5c5c;
        }
    </style>
</head>
<body>

<?php include 'menu.php'; ?>

<h1>Daftar Pengguna</h1>

<!-- Form Pencarian -->
<form method="GET" action="" class="search-form">
    <input type="text" name="search" placeholder="Cari pengguna..." required>
    <button type="submit">🔍 Cari</button>
</form>

<div class="container">
    <table>
        <tr>
            <th>ID Pengguna</th>
            <th>Gambar Profil</th>
            <th>Nama Pengguna</th>
            <th>Aksi</th>
        </tr>
        <?php
        if ($result && mysqli_num_rows($result) > 0) {
            while ($row = mysqli_fetch_assoc($result)) {
                echo "<tr>";
                echo "<td>" . htmlspecialchars($row['Id_pengguna']) . "</td>";

                // Menampilkan gambar profil
                $gambarFile = !empty($row['Gambar_Profil']) ? $row['Gambar_Profil'] : "default.png";
                $gambar_profil = "../uploads/" . htmlspecialchars($gambarFile, ENT_QUOTES, 'UTF-8');
                echo "<td><img src='$gambar_profil' class='profile-img'></td>";
               

                echo "<td>" . htmlspecialchars($row['pengguna']) . "</td>";
                echo "<td class='action-buttons'>";
                echo "<a href='ubahPengguna.php?Id_pengguna=" . urlencode($row['Id_pengguna']) . "'>Edit</a> ";
                echo "<a href='hapusPengguna.php?Id_pengguna=" . urlencode($row['Id_pengguna']) . "' class='hapus' onclick='return confirm(\"Apakah Anda yakin ingin menghapus pengguna ini?\")'>Hapus</a>";
                echo "</td>";
                echo "</tr>";
            }
        } else {
            echo "<tr><td colspan='4'>Tidak ada data pengguna</td></tr>";
        }

        mysqli_stmt_close($stmt);
        mysqli_close($conn);
        ?>
    </table>
</div>

<footer>
    <?php include 'footer.php'; ?>
</footer>

</body>
</html>