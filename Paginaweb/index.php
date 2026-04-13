<?php session_start(); ?>
<!DOCTYPE html>
<html lang="es">

<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>TechWorld</title>

<link rel="stylesheet" href="css/styles.css">
<link rel="stylesheet" href="css/index.css">

</head>

<body>

<header>

<h1>TechWorld</h1>

<nav class="navbar">
<ul>
<li><a href="index.php">Inicio</a></li>
<li><a href="producto.html">Productos</a></li>
<li><a href="tecnologia.html">Tecnología</a></li>
<li><a href="contacto.html">Contacto</a></li>

<?php if (isset($_SESSION["id_cliente"])): ?>
<li><a href="perfil.php">Mi perfil</a></li>
<li><a href="logout.php">Cerrar sesión</a></li>
<?php else: ?>
<li><a href="login.html">Login</a></li>
<li><a href="registro.html">Registrarse</a></li>
<?php endif; ?>

</ul>
</nav>

<?php if (isset($_SESSION["id_cliente"])): ?>
<p>
Bienvenido, <?php echo $_SESSION["nombre"]; ?>
</p>
<?php endif; ?>

</header>

<main>

<section class="hero">

<h2>Bienvenido a TechWorld</h2>

<p>
Tu tienda de tecnología donde encontrarás laptops, smartphones,
accesorios y computadoras gaming de alta calidad.
</p>

<a href="producto.html" class="btn blue">Ver Productos</a>

</section>

<section class="info-section">

<h2>Misión</h2>

<p>
Ofrecer dispositivos tecnológicos modernos y confiables que ayuden a las
personas a mejorar su productividad, comunicación y entretenimiento.
Buscamos brindar productos de calidad con un servicio excelente.
</p>

</section>

<section class="info-section">

<h2>Visión</h2>

<p>
Convertirnos en una tienda tecnológica reconocida por la innovación,
la calidad de nuestros productos y la satisfacción de nuestros clientes
en el mundo digital.
</p>

</section>

<section class="info-section valores">

<h2>Valores</h2>

<ul>
<li>Innovación tecnológica</li>
<li>Calidad en los productos</li>
<li>Compromiso con los clientes</li>
<li>Responsabilidad y confianza</li>
<li>Mejora continua</li>
</ul>

</section>

</main>

<footer>
<p>© 2026 TechWorld</p>
</footer>

</body>
</html>