<?php
require 'config.php';

if (!isset($_SESSION["usuario_id"])) {
    header("Location: login.php");
    exit;
}

$nombre = $_SESSION["usuario_nombre"];
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Zona protegida</title>
</head>
<body>
    <h1>Bienvenido, <?php echo htmlspecialchars($nombre); ?></h1>
    <p>Esta es una página solo para usuarios autenticados.</p>

    <p><a href="logout.php">Cerrar sesión</a></p>
</body>
</html>
