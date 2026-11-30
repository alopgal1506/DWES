<?php

try {
    $conexion = new mysqli("mysql_db", "root", "root", "banco");
    $conexion->set_charset("utf8");

} catch (mysqli_sql_exception $e) {
    die("Error de conexión: " . $e->getMessage());
}

if (isset($_GET['dni'])) {

    $dni = $_GET['dni'];

    $sql = "DELETE FROM cliente WHERE DNI = ?";

    $stmt = $conexion->prepare($sql);
    $stmt->bind_param("s", $dni);

    $stmt->execute();

}

header("Location: index.php");
exit();

?>