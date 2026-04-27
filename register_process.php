<?php
require_once 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama  = htmlspecialchars($_POST['nama']);
    $email = filter_var($_POST['email'], FILTER_SANITIZE_EMAIL);
    $pass  = $_POST['password'];

    $hashed_password = password_hash($pass, PASSWORD_DEFAULT);

    try {
        $checkEmail = $conn->prepare("SELECT email FROM users WHERE email = :email");
        $checkEmail->bindParam(':email', $email);
        $checkEmail->execute();

        if ($checkEmail->rowCount() > 0) {
            echo "<script>alert('Email sudah terdaftar!'); window.location='index.php';</script>";
        } else {
            $sql = "INSERT INTO users (nama, email, password) VALUES (:nama, :email, :password)";
            $stmt = $conn->prepare($sql);
            $stmt->bindParam(':nama', $nama);
            $stmt->bindParam(':email', $email);
            $stmt->bindParam(':password', $hashed_password);

            if ($stmt->execute()) {
                echo "<script>alert('Registrasi Berhasil!'); window.location='login.php';</script>";
            }
        }
    } catch(PDOException $e) {
        echo "Terjadi kesalahan: " . $e->getMessage();
    }
}
?>