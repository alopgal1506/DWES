<?php

try {

    $conexion = new mysqli("mysql_db", "root", "root", "almacen");
    $conexion->set_charset("utf8");

} catch (mysqli_sql_exception $e) {

    die("Error de conexión: " . $e->getMessage());

}


// RECOGER CÓDIGO

$codigo = $_GET['codigo'] ?? '';


// COMPROBAR SI EXISTE EL CÓDIGO

$sql = "SELECT * FROM articulo WHERE codigo=?";

$stmt = $conexion->prepare($sql);
$stmt->bind_param("s", $codigo);
$stmt->execute();

$resultado = $stmt->get_result();


// SI EXISTE

if ($resultado->num_rows > 0) {

    // ELIMINAR ARTÍCULO

    $sql = "DELETE FROM articulo WHERE codigo=?";

    $stmt = $conexion->prepare($sql);
    $stmt->bind_param("s", $codigo);

    if ($stmt->execute()) {

        header("Location: index.php");
        exit();

    } else {

        echo "Error al eliminar el artículo: " . $stmt->error;

    }

} else {

    echo "No existe un artículo con ese código.";

}

?>