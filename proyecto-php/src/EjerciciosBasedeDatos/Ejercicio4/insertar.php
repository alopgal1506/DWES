<?php

try {
    $conexion = new mysqli("mysql_db", "root", "root", "almacen");
    $conexion->set_charset("utf8");

} catch (mysqli_sql_exception $e) {
    die("Error de conexión: " . $e->getMessage());
}

if (isset($_POST['nuevo'])) {

    $codigo = $_POST['codigo'];
    $descripcion = $_POST['descripcion'];
    $precioCompra = $_POST['precioCompra'];
    $precioVenta = $_POST['precioVenta'];
    $stock = $_POST['stock'];

    $sql = "INSERT INTO articulo (codigo, descripcion, precioCompra, precioVenta, stock)
            VALUES (?, ?, ?, ?, ?)";

    $stmt = $conexion->prepare($sql);
    /*Se para cada "s" string y la "i" números */
    $stmt->bind_param("ssssi", $codigo, $descripcion, $precioCompra, $precioVenta,$stock);

    $stmt->execute();

}

header("Location: index.php");
exit();

?>