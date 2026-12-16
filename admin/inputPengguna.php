<?php include "../koneksi.php"; ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Input Data Pengguna</title>
    <link rel="stylesheet" href="styles.css" type="text/css">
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
            margin: 50px auto;
        }

        h1 {
            text-align: center;
            color: #333;
            font-size: 22px;
            margin-bottom: 30px;
        }

        label {
            display: block;
            margin-bottom: 6px;
            font-weight: bold;
            font-size: 15px;
            color: #333;
        }

        .input-group {
            margin-bottom: 12px;
        }

        input[type="text"],
        input[type="password"],
        input[type="file"],
        select {
            width: 100%;
            max-width: 300px;
            padding: 7px;
            border: 1px solid #ccc;
            border-radius: 4px;
            font-size: 14px;
        }

        input[type="submit"] {
            width: 100%;
            max-width: 300px;
            background-color: #dbd3ca;
            color: black;
            padding: 8px;
            border: none;
            font-size: 14px;
            border-radius: 4px;
            cursor: pointer;
            margin-top: 10px;
        }

        input[type="submit"]:hover {
            background-color: #c2bbb2;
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

<!-- Navbar -->
<?php include 'menu.php'; ?>

<!-- Form Card -->
<div class="form-container">
    <div class="form-card">
        <h1>Form Tambah Pengguna</h1>
        <form action="simpanPengguna.php" method="post" enctype="multipart/form-data">
            <div class="input-group">
                <label for="pengguna">Nama Pengguna:</label>
                <input type="text" name="pengguna" required>
            </div>

            <div class="input-group">
                <label for="password">Password:</label>
                <input type="password" name="password" required>
            </div>

            <div class="input-group">
                <label for="Gambar_Profil">Gambar Profil:</label>
                <input type="file" name="Gambar_Profil" accept="image/*">
            </div>

            <div class="input-group">
                <label for="role">Role:</label>
                <select name="role" required>
                    <option value="user">User</option>
                    <option value="admin">Admin</option>
                </select>
            </div>

            <input type="submit" value="Simpan">
        </form>
    </div>
</div>

<!-- Footer -->
<footer>
    <?php include 'footer.php'; ?>
</footer>

</body>
</html>