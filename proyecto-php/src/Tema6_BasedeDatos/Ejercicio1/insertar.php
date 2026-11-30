<?php

try {
    $conexion = new mysqli("mysql_db", "root", "root", "banco");
    $conexion->set_charset("utf8");

} catch (mysqli_sql_exception $e) {
    die("Error de conexión: " . $e->getMessage());
}

if (isset($_POST['nuevo'])) {

    $dni = $_POST['dni'];
    $nombre = $_POST['nombre'];
    $direccion = $_POST['direccion'];
    $telefono = $_POST['telefono'];

    $sql = "INSERT INTO cliente (DNI, nombre, direccion, telefono)
            VALUES (?, ?, ?, ?)";

    $stmt = $conexion->prepare($sql);
    $stmt->bind_param("ssss", $dni, $nombre, $direccion, $telefono);

    $stmt->execute();

}

header("Location: index.php");
exit();

?>