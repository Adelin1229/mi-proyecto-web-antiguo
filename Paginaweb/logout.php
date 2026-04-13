<?php
/* abre la sesión actual del usuario */
session_start();

/*Esto borra la sesión del usuario.*/
session_destroy();
/*Después de cerrar la sesión, redirige al usuario a index.php. */
header("Location: index.php");
exit;
?>