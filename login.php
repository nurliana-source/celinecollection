<?php
session_start();
include "koneksi.php";

// Jika sudah login, arahkan ke halaman utama
if (isset($_SESSION['Id_pengguna'])) {
    header("Location: index.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Login Pengguna - Celine Collection</title>
    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: 'Segoe UI', sans-serif;
            background-color: #f4faff;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        .wrapper {
            flex: 1;
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        .banner-img {
            width: 100%;
            max-height: 250px;
            overflow: hidden;
            background: linear-gradient(to right, #38b6ff, #4fc3f7);
        }

        .banner-img img {
            width: 100%;
            height: auto;
            display: block;
            opacity: 0.95;
        }

        h1 {
            margin-top: 30px;
            color: #007acc;
            font-size: 28px;
            text-align: center;
        }

        .form-container {
            background-color: #ffffff;
            margin: 30px 0;
            padding: 35px 40px;
            border-radius: 12px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.1);
            max-width: 420px;
            width: 90%;
            transition: all 0.3s ease;
        }

        .form-container:hover {
            box-shadow: 0 10px 25px rgba(0,0,0,0.15);
        }

        label {
            display: block;
            margin-top: 16px;
            font-weight: 600;
            color: #333;
        }

        input[type="text"],
        input[type="password"] {
            width: 100%;
            padding: 12px;
            margin-top: 6px;
            border: 2px solid #38b6ff;
            border-radius: 6px;
            font-size: 15px;
            transition: border-color 0.3s ease;
        }

        input[type="text"]:focus,
        input[type="password"]:focus {
            border-color: #007acc;
            outline: none;
        }

        input[type="submit"] {
            margin-top: 25px;
            width: 100%;
            background-color: #38b6ff;
            border: none;
            color: white;
            padding: 12px;
            font-size: 16px;
            font-weight: bold;
            border-radius: 6px;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }

        input[type="submit"]:hover {
            background-color: #2c9cd7;
        }

        footer {
            background-color: #38b6ff;
            color: white;
            text-align: center;
            padding: 15px;
            font-size: 14px;
        }

        @media screen and (max-width: 480px) {
            .form-container {
                padding: 25px 20px;
            }

            h1 {
                font-size: 24px;
            }
        }
    </style>
</head>
<body>

<div class="wrapper">
    <!-- Banner -->
    <div class="banner-img">
        <img src="uploads/CELINE COLLECTION.jpg" alt="Banner Celine Collection" />
    </div>

    <h1>Login Pengguna</h1>

    <div class="form-container">
        <form action="cekLogin.php" method="post">
            <label for="pengguna">Nama Pengguna:</label>
            <input type="text" name="pengguna" id="pengguna" required />

            <label for="password">Password:</label>
            <input type="password" name="password" id="password" required />

            <input type="submit" value="Login" />
        </form>
    </div>
</div>

<footer>
    &copy; <?= date("Y") ?> Celine Collection. All rights reserved.
</footer>

</body>
</html>