<?php
include("conexion.php");

$nombre = $_POST["nombre"];
$apellido = $_POST["apellido"];
$correo = $_POST["correo"];
$contrasena = $_POST["contrasena"];
$telefono = $_POST["telefono"];
$direccion = $_POST["direccion"];

/* Hash hace la contraseña mas segura */
$hash = password_hash($contrasena, PASSWORD_DEFAULT);

/* guarda una consulta SQL en una variable. */
$sqlVerificar = "SELECT id_cliente FROM cliente WHERE correo = ?";

/* Ejecuta la consulta de forma segura */
$stmtVerificar = $conn->prepare($sqlVerificar);

/* Se pone el correo de la consulta */
$stmtVerificar->bind_param("s", $correo);

/* Ejecuta la consulta en mariadb */
$stmtVerificar->execute();

/* Obtiene el resultado de la consulta */
$resultado = $stmtVerificar->get_result();

/* num_rows devuelve el número de filas encontradas */
if ($resultado->num_rows > 0) {
    echo "Este correo ya está registrado. <a href='registro.html'>Volver</a>";
    exit;
}

/* guarda una consulta SQL en una variable */
$sql = "INSERT INTO cliente (nombre, apellido, correo, contrasena, telefono, direccion)
        VALUES (?, ?, ?, ?, ?, ?)";

/* Prepara la consulta SQL para su ejecución */
$stmt = $conn->prepare($sql);

/* Asocia los parámetros a la consulta preparada. 
"ssssss" indica que todos los parámetros son de tipo string */
$stmt->bind_param("ssssss", $nombre, $apellido, $correo, $hash, $telefono, $direccion);

/* aqui se intenta ejecutar la consulta, osea el usuario en la base de datos */
if ($stmt->execute()) {
    echo "Cuenta creada correctamente. <a href='login.html'>Iniciar sesión</a>";
} else {
    echo "Error al registrar usuario: " . $stmt->error;
}
?>