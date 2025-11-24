<?php
require 'config.php';
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST["email"];
    $password = $_POST["password"];

    $stmt = $conn->prepare("SELECT id, name, password FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
        $stmt->bind_result($id, $name, $hashedPassword);
        $stmt->fetch();

        if (password_verify($password, $hashedPassword)) {
            $_SESSION["user_id"] = $id;
            $_SESSION["user_name"] = $name;

            echo "<script>alert('Login realizado com sucesso!'); window.location='../index.php';</script>";
            exit;
        } else {
            echo "<script>alert('Senha incorreta!'); window.location='../html/login.html';</script>";
        }
    } else {
        echo "<script>alert('Email não encontrado!'); window.location='../html/login.html';</script>";
    }
}
?>
