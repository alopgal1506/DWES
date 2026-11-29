<?php

try {
    $conexion = new mysqli("mysql_db", "root", "root", "banco");
    $conexion->set_charset("utf8");

} catch (mysqli_sql_exception $e) {
    die("Error de conexión: " . $e->getMessage());
}


// COMPROBAR SI EXISTE EL DNI
$dni = $_POST['dni'];

$sql = "SELECT * FROM cliente WHERE DNI=?";

$stmt = $conexion->prepare($sql);
$stmt->bind_param("s", $dni);
$stmt->execute();

$resultado = $stmt->get_result();


// SI EL DNI YA EXISTE
if ($resultado->num_rows > 0) {

    echo "Ya existe un cliente con ese DNI.";

} else {

    // INSERTAR CLIENTE
    $nombre = $_POST['nombre'];
    $direccion = $_POST['direccion'];
    $telefono = $_POST['telefono'];

    $sql = "INSERT INTO cliente (DNI, nombre, direccion, telefono) VALUES (?, ?, ?, ?)";

    $stmt = $conexion->prepare($sql);
    $stmt->bind_param("ssss", $dni, $nombre, $direccion, $telefono);

    if ($stmt->execute()) {

        header("Location: index.php");
        exit();

    } else {

        echo "Error al insertar el cliente: " . $stmt->error;

    }
}

$conexion->close();

?>