<?php

session_start();

try {

    $conexion = new mysqli("mysql_db", "root", "root", "almacen");
    $conexion->set_charset("utf8");

} catch (mysqli_sql_exception $e) {

    die("Error de conexión: " . $e->getMessage());

}


// COMPROBAR SI EL CARRITO ESTÁ VACÍO

if (empty($_SESSION['carrito'])) {

    die("El carrito está vacío.");

}


// CREAR CARPETA DE FACTURAS

if (!is_dir("facturas")) {

    mkdir("facturas", 0775, true);

}


// VARIABLES DE LA FACTURA

$total = 0;

$contenido = "FACTURA DE COMPRA\n";

$contenido .= "============================\n\n";

$contenido .= "PRODUCTOS COMPRADOS:\n\n";


// AGRUPAR PRODUCTOS REPETIDOS

$productos = array_count_values($_SESSION['carrito']);


// RECORRER LOS PRODUCTOS

foreach ($productos as $codigo => $cantidad) {


    // BUSCAR ARTÍCULO

    $sql = "SELECT * FROM articulo WHERE codigo=?";

    $stmt = $conexion->prepare($sql);
    $stmt->bind_param("s", $codigo);
    $stmt->execute();

    $resultado = $stmt->get_result();


    if ($resultado->num_rows > 0) {

        $fila = $resultado->fetch_assoc();


        // DATOS DEL ARTÍCULO

        $descripcion = $fila['descripcion'];

        $precio = (float)$fila['precioVenta'];


        // CALCULAR PRECIO CON IVA DEL 21%

        $precioIVA = $precio * 1.21;


        // CALCULAR SUBTOTAL

        $subtotal = $precioIVA * $cantidad;


        // SUMAR AL TOTAL

        $total += $subtotal;


        // ESCRIBIR PRODUCTO EN LA FACTURA

        $contenido .= "Código: $codigo\n";

        $contenido .= "Descripción: $descripcion\n";

        $contenido .= "Cantidad: $cantidad\n";

        $contenido .= "Precio con IVA: " . number_format($precioIVA, 2, ',', '.') . " euros\n";

        $contenido .= "Subtotal: " . number_format($subtotal, 2, ',', '.') . " euros\n";

        $contenido .= "----------------------------\n";

    }

}


// ESCRIBIR TOTAL DE LA FACTURA

$contenido .= "\n";

$contenido .= "TOTAL DE LA FACTURA CON IVA: ";

$contenido .= number_format($total, 2, ',', '.') . " euros\n";


// CREAR NOMBRE DEL ARCHIVO

$nombreFactura = "factura_" . date("Ymd_His") . "_" . bin2hex(random_bytes(4)) . ".txt";


// RUTA DEL ARCHIVO

$ruta = "facturas/" . $nombreFactura;


// CREAR FACTURA

if (file_put_contents($ruta, $contenido) === false) {

    die("Error al crear la factura.");

}


// VACIAR CARRITO

unset($_SESSION['carrito']);

?>


<!DOCTYPE html>
<html lang="es">

<head>

    <meta charset="UTF-8">

    <title>Factura</title>

</head>

<body>

    <h2>Pedido procesado correctamente</h2>

    <p>La factura se ha generado correctamente.</p>


    <a href="<?php echo htmlspecialchars($ruta); ?>" target="_blank">

        Consultar factura

    </a>


    <br><br>


    <a href="index.php">

        Volver al almacén

    </a>

</body>

</html>