<?php

try {
    $conexion = new mysqli("mysql_db", "root", "root", "almacen");
    $conexion->set_charset("utf8");

} catch (mysqli_sql_exception $e) {
    die("Error de conexión: " . $e->getMessage());
}

if (isset($_GET['codigo'])) {

    $codigo = $_GET['codigo'];

    $sql = "DELETE FROM articulo WHERE codigo = ?";

    $stmt = $conexion->prepare($sql);
    $stmt->bind_param("s", $codigo);

    $stmt->execute();

}

header("Location: index.php");
exit();

?>