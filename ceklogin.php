<?php
session_start();
include "koneksi.php";
error_reporting(E_ALL);
ini_set('display_errors', 1);

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $pengguna = trim($_POST["pengguna"]);
    $password = trim($_POST["password"]);

    $stmt = $conn->prepare("SELECT Id_pengguna, pengguna, password, role FROM pengguna WHERE pengguna = ?");
    if (!$stmt) {
        die("Query error: " . $conn->error);
    }
    $stmt->bind_param("s", $pengguna);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result && $result->num_rows > 0) {
        $row = $result->fetch_assoc();

        if (password_verify($password, $row["password"])) {
            $_SESSION["Id_pengguna"] = $row["Id_pengguna"];
            $_SESSION["pengguna"]    = $row["pengguna"];
            $_SESSION["role"]        = $row["role"];

            if ($row["role"] === "admin") {
                header("Location: admin/index.php");
            } else {
                header("Location: user/index.php");
            }
            exit;
        } else {
            echo "<script>alert('Password salah!'); window.history.back();</script>";
        }
    } else {
        echo "<script>alert('Nama pengguna tidak ditemukan!'); window.history.back();</script>";
    }

    $stmt->close();
    $conn->close();
} else {
    echo "<script>alert('Permintaan tidak valid.'); window.history.back();</script>";
}
?>