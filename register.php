<?php
require 'config.php';

$errores = [];
$exito = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nombre = trim($_POST["nombre"] ?? "");
    $correo = trim($_POST["correo"] ?? "");
    $password = trim($_POST["password"] ?? "");
    $password2 = trim($_POST["password2"] ?? "");

    if ($nombre === "" || $correo === "" || $password === "" || $password2 === "") {
        $errores[] = "Todos los campos son obligatorios.";
    }

    if (!filter_var($correo, FILTER_VALIDATE_EMAIL)) {
        $errores[] = "El correo no tiene un formato válido.";
    }

    if ($password !== $password2) {
        $errores[] = "Las contraseñas no coinciden.";
    }

    if (strlen($password) < 6) {
        $errores[] = "La contraseña debe tener al menos 6 caracteres.";
    }

    if (empty($errores)) {
        $stmt = $pdo->prepare("SELECT id FROM usuarios WHERE correo = :correo");
        $stmt->execute(['correo' => $correo]);

        if ($stmt->rowCount() > 0) {
            $errores[] = "Ya existe un usuario registrado con ese correo.";
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);

            $stmt = $pdo->prepare("INSERT INTO usuarios (nombre, correo, password)
                                   VALUES (:nombre, :correo, :password)");
            $stmt->execute([
                'nombre' => $nombre,
                'correo' => $correo,
                'password' => $hash
            ]);

            $exito = "Usuario registrado correctamente. Ahora puedes iniciar sesión.";
            $nombre = "";
            $correo = "";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registro</title>
</head>
<body>
    <h1>Registro de usuario</h1>

    <?php if (!empty($errores)): ?>
        <ul style="color:red;">
            <?php foreach ($errores as $e): ?>
                <li><?php echo htmlspecialchars($e); ?></li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>

    <?php if ($exito): ?>
        <p style="color:green;"><?php echo htmlspecialchars($exito); ?></p>
    <?php endif; ?>

    <form method="post" action="">
        <label>Nombre:</label><br>
        <input type="text" name="nombre" value="<?php echo htmlspecialchars($nombre ?? ""); ?>"><br><br>

        <label>Correo:</label><br>
        <input type="email" name="correo" value="<?php echo htmlspecialchars($correo ?? ""); ?>"><br><br>

        <label>Contraseña:</label><br>
        <input type="password" name="password"><br><br>

        <label>Repetir contraseña:</label><br>
        <input type="password" name="password2"><br><br>

        <button type="submit">Registrarse</button>
    </form>

    <p>¿Ya tienes cuenta? <a href="login.php">Inicia sesión aquí</a></p>
</body>
</html>
