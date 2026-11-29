<?php

try {
    $conexion = new mysqli("mysql_db", "root", "root", "almacen");
    $conexion->set_charset("utf8");

} catch (mysqli_sql_exception $e) {
    die("Error de conexión: " . $e->getMessage());
}

// COMPROBAR SI EXISTE EL codigo
$codigo = $_GET['codigo'];

$sql = "SELECT * FROM articulo WHERE codigo=?";

$stmt = $conexion->prepare($sql);
$stmt->bind_param("s", $codigo);
$stmt->execute();

$resultado = $stmt->get_result();

if ($resultado->num_rows > 0) {

    $sql = "DELETE FROM articulo WHERE codigo = ?";

    $stmt = $conexion->prepare($sql);
    $stmt->bind_param("s", $codigo);

    if ($stmt->execute()) {
        header("Location: index.php");
        exit();
    } else {
        echo "Error al eliminar el articulo: " . $stmt->error;
    }

} else {

    echo "No existe un articulo con ese codigo";
}

?>