<?php
session_start();
include("conexion.php");

$correo = $_POST["correo"];
$contrasena = $_POST["contrasena"];

$sql = "SELECT id_cliente, nombre, apellido, correo, contrasena
        FROM cliente
        WHERE correo = ?";

$stmt = $conn->prepare($sql);

/*el ? del correo se remplaza en s 
osea que el correo es de tipo string */
$stmt->bind_param("s", $correo);

/*ejectuta consulta*/
$stmt->execute();

/*guarda el resultado de la consulta(select) */
$resultado = $stmt->get_result();

/*=== 1 porque esperamos un solo usuario por correo.*/
if ($resultado->num_rows === 1) {

/*Eso convierte la fila en algo que puedes leer por nombre de columna.*/
    $usuario = $resultado->fetch_assoc();
    /*la contraseña que el usuario escribió ahora se compara
con la contraseña encriptada guardada en la base de datos*/
    if (password_verify($contrasena, $usuario["contrasena"])) {
        /*“recuerda a este usuario como el que inició sesión”. */
        $_SESSION["id_cliente"] = $usuario["id_cliente"];
        $_SESSION["nombre"] = $usuario["nombre"];
        $_SESSION["apellido"] = $usuario["apellido"];
        $_SESSION["correo"] = $usuario["correo"];

        /*Esto manda al usuario a index.php. */
        header("Location: perfil.php");
        exit;
    } else {
            echo "Contraseña incorrecta. <a href='login.html'>Volver</a>";
    }
} else {
           echo "Correo no encontrado. <a href='login.html'>Volver</a>";
}
?>