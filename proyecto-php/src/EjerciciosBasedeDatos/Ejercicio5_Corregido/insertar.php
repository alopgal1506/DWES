<?php

try {
    $conexion = new mysqli("mysql_db", "root", "root", "almacen");
    $conexion->set_charset("utf8");

} catch (mysqli_sql_exception $e) {
    die("Error de conexión: " . $e->getMessage());
}

// COMPROBAR SI EXISTE EL codigo
$codigo = $_POST['codigo'];

$sql = "SELECT * FROM articulo WHERE codigo=?";

$stmt = $conexion->prepare($sql);
$stmt->bind_param("s", $codigo);
$stmt->execute();

$resultado = $stmt->get_result();

// SI EL codigo YA EXISTE
if ($resultado->num_rows > 0) {

    echo "Ya existe un articulo con ese codigo.";

} else {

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

   if ($stmt->execute()) {
        header("Location: index.php");
        exit();
    } else {
        echo "Error al insertar el articulo: " . $stmt->error;
    }
}


?>