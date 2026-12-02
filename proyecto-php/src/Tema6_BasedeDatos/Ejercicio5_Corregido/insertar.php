<?php

try {

    $conexion = new mysqli("mysql_db", "root", "root", "almacen");
    $conexion->set_charset("utf8");

} catch (mysqli_sql_exception $e) {

    die("Error de conexión: " . $e->getMessage());

}


// RECOGER DATOS DEL FORMULARIO

$codigo = $_POST['codigo'];
$descripcion = $_POST['descripcion'];
$precioCompra = $_POST['precioCompra'];
$precioVenta = $_POST['precioVenta'];
$stock = $_POST['stock'];


// COMPROBAR SI EXISTE EL CÓDIGO

$sql = "SELECT * FROM articulo WHERE codigo=?";

$stmt = $conexion->prepare($sql);
$stmt->bind_param("s", $codigo);
$stmt->execute();

$resultado = $stmt->get_result();


// SI EL CÓDIGO YA EXISTE

if ($resultado->num_rows > 0) {

    die("Ya existe un artículo con ese código.");

} else {

    // INSERTAR ARTÍCULO

    $sql = "INSERT INTO articulo (codigo, descripcion, precioCompra, precioVenta, stock)
            VALUES (?, ?, ?, ?, ?)";

    $stmt = $conexion->prepare($sql);

    $stmt->bind_param("ssssi", $codigo, $descripcion, $precioCompra, $precioVenta, $stock);


    if ($stmt->execute()) {

        header("Location: index.php");
        exit();

    } else {

        echo "Error al insertar el artículo: " . $stmt->error;

    }

}

?>