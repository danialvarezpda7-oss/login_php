<?php
session_start(); // Iniciar sesión en toda la app

$host = "localhost";
$dbname = "login_php";

// En MAMP por defecto en Mac:
//   usuario: root
//   contraseña: root
$user = "root";
$pass = "root";

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Error de conexión: " . $e->getMessage());
}
?>
