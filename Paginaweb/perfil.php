<?php
session_start();

if (!isset($_SESSION["id_cliente"])) {
    header("Location: login.html");
    exit;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Mi perfil</title>
<link rel="stylesheet" href="css/styles.css">
</head>
<body>

<header>
<h1>TechWorld</h1>
</header>

<main>
    <h2>Mi perfil</h2>

    <div class="formulario">
        <p><strong>ID:</strong> <?php echo $_SESSION["id_cliente"]; ?></p>
        <p><strong>Nombre:</strong> <?php echo $_SESSION["nombre"]; ?></p>
        <p><strong>Apellido:</strong> <?php echo $_SESSION["apellido"]; ?></p>
        <p><strong>Correo:</strong> <?php echo $_SESSION["correo"]; ?></p>

        <a href="index.php" class="btn-volver">Ir al inicio</a>
        <a href="logout.php" class="btn-vaciar">Cerrar sesión</a>
    </div>
</main>

</body>
</html>