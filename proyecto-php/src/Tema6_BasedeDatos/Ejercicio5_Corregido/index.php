<?php

try {
    $conexion = new mysqli("mysql_db", "root", "root", "almacen");
    $conexion->set_charset("utf8");

} catch (mysqli_sql_exception $e) {
    die("Error de conexión: " . $e->getMessage());
}


// MODIFICAR ARTÍCULO
if (isset($_POST['modificar'])) {

    $codigo = $_POST['codigo'];
    $descripcion = $_POST['descripcion'];
    $precioCompra = $_POST['precioCompra'];
    $precioVenta = $_POST['precioVenta'];
    $stock = $_POST['stock'];

    // COMPROBAR SI EXISTE EL codigo
    $sql = "SELECT * FROM articulo WHERE codigo=?";

    $stmt = $conexion->prepare($sql);
    $stmt->bind_param("s", $codigo);
    $stmt->execute();

    $resultado = $stmt->get_result();

    if ($resultado->num_rows > 0) {

        $sql = "UPDATE articulo SET descripcion=?, precioCompra=?, precioVenta=?, stock=? WHERE codigo=?";

        $stmt = $conexion->prepare($sql);
        $stmt->bind_param("sssss", $descripcion, $precioCompra, $precioVenta, $stock, $codigo);

        if ($stmt->execute()) {
            header("Location: index.php");
            exit();
        } else {
            echo "Error al modificar el articulo: " . $stmt->error;
        }

    } else {

        echo "No existe un articulo con ese codigo";

    }
}


// ENTRADA DE MERCANCÍA
if (isset($_POST['entrada'])) {

    $codigo = $_POST['codigo'];
    $cantidad = $_POST['cantidad'];

    $sql = "UPDATE articulo SET stock = stock + ? WHERE codigo=?";

    $stmt = $conexion->prepare($sql);
    $stmt->bind_param("is", $cantidad, $codigo);
    $stmt->execute();

    header("Location: index.php");
    exit();
}


// SALIDA DE MERCANCÍA
if (isset($_POST['salida'])) {

    $codigo = $_POST['codigo'];
    $cantidad = $_POST['cantidad'];

    $sql = "UPDATE articulo SET stock = stock - ? WHERE codigo=? AND stock >= ?";

    $stmt = $conexion->prepare($sql);
    $stmt->bind_param("isi", $cantidad, $codigo, $cantidad);
    $stmt->execute();

    if ($stmt->affected_rows == 0) {

        echo "No hay suficiente stock para realizar la salida.";

    } else {

        header("Location: index.php");
        exit();

    }
}


// BUSCAR ARTÍCULO PARA MODIFICAR
$articuloEditar = null;

if (isset($_GET['editar'])) {

    $codigo = $_GET['editar'];

    $sql = "SELECT * FROM articulo WHERE codigo=?";

    $stmt = $conexion->prepare($sql);
    $stmt->bind_param("s", $codigo);
    $stmt->execute();

    $resultadoEditar = $stmt->get_result();

    $articuloEditar = $resultadoEditar->fetch_assoc();

}


// BUSCAR ARTÍCULO PARA ENTRADA O SALIDA
$articuloMovimiento = null;
$tipoMovimiento = "";

if (isset($_GET['entrada'])) {

    $codigo = $_GET['entrada'];
    $tipoMovimiento = "entrada";

} else if (isset($_GET['salida'])) {

    $codigo = $_GET['salida'];
    $tipoMovimiento = "salida";

}


if ($tipoMovimiento != "") {

    $sql = "SELECT * FROM articulo WHERE codigo=?";

    $stmt = $conexion->prepare($sql);
    $stmt->bind_param("s", $codigo);
    $stmt->execute();

    $resultadoMovimiento = $stmt->get_result();

    $articuloMovimiento = $resultadoMovimiento->fetch_assoc();

}


// PAGINACIÓN
$registrosPorPagina = 5;

// Obtener la página actual
$pagina = isset($_GET['pagina']) ? (int)$_GET['pagina'] : 1;

if ($pagina < 1) {
    $pagina = 1;
}

// Calcular desde qué registro empezar
$inicio = ($pagina - 1) * $registrosPorPagina;

// Contar todos los articulos
$totalArticulo = $conexion->query("SELECT COUNT(*) AS total FROM articulo");
$total = $totalArticulo->fetch_assoc()['total'];

// Calcular el número total de páginas
$totalPaginas = ceil($total / $registrosPorPagina);

// Obtener los articulos de la página actual
$resultado = $conexion->query("SELECT * FROM articulo LIMIT $inicio, $registrosPorPagina");


?>


<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Mantenimiento de artículos</title>
</head>

<body>

    <h2>Mantenimiento de artículos</h2>

    <table border="1">

        <tr>
            <th>Código</th>
            <th>Descripción</th>
            <th>Precio de Compra</th>
            <th>Precio de Venta</th>
            <th>Margen</th>
            <th>Stock</th>
            <th></th>
            <th></th>
            <th></th>
            <th></th>
        </tr>

        <?php while ($fila = $resultado->fetch_assoc()) { ?>

            <tr>

                <td><?php echo htmlspecialchars($fila['codigo']); ?></td>
                <td><?php echo htmlspecialchars($fila['descripcion']); ?></td>
                <td><?php echo htmlspecialchars($fila['precioCompra']); ?></td>
                <td><?php echo htmlspecialchars($fila['precioVenta']); ?></td>

                <td>
                    <?php echo htmlspecialchars((int)$fila['precioVenta'] - (int)$fila['precioCompra']); ?>
                </td>

                <td><?php echo htmlspecialchars($fila['stock']); ?></td>

                <td>
                    <a href="eliminar.php?codigo=<?php echo urlencode($fila['codigo']); ?>">
                        <button style="background-color: red;">Eliminar</button>
                    </a>
                </td>

                <td>
                    <a href="index.php?editar=<?php echo urlencode($fila['codigo']); ?>">
                        <button style="background-color: yellow;">Modificar</button>
                    </a>
                </td>

                <td>
                    <a href="index.php?salida=<?php echo urlencode($fila['codigo']); ?>">
                        <button style="background-color: orange;">Salida Mercancía</button>
                    </a>
                </td>

                <td>
                    <a href="index.php?entrada=<?php echo urlencode($fila['codigo']); ?>">
                        <button style="background-color: lightgreen;">Entrada Mercancía</button>
                    </a>
                </td>

            </tr>

        <?php } ?>

        <tr>

            <form method="POST" action="<?php echo $articuloEditar ? 'index.php' : 'insertar.php'; ?>">

                <td>
                    <input type="text" name="codigo"
                        value="<?php echo $articuloEditar ? htmlspecialchars($articuloEditar['codigo']) : ''; ?>"
                        <?php echo $articuloEditar ? 'readonly' : ''; ?>
                        required>
                </td>

                <td>
                    <input type="text" name="descripcion"
                        value="<?php echo $articuloEditar ? htmlspecialchars($articuloEditar['descripcion']) : ''; ?>"
                        required>
                </td>

                <td>
                    <input type="text" name="precioCompra"
                        value="<?php echo $articuloEditar ? htmlspecialchars($articuloEditar['precioCompra']) : ''; ?>"
                        required>
                </td>

                <td>
                    <input type="text" name="precioVenta"
                        value="<?php echo $articuloEditar ? htmlspecialchars($articuloEditar['precioVenta']) : ''; ?>"
                        required>
                </td>

                <td>
                    <?php

                    if ($articuloEditar) {
                        echo (int)$articuloEditar['precioVenta'] - (int)$articuloEditar['precioCompra'];
                    } else {
                        echo "0";
                    }

                    ?> €
                </td>

                <td>
                    <input type="text" name="stock"
                        value="<?php echo $articuloEditar ? htmlspecialchars($articuloEditar['stock']) : ''; ?>"
                        required>
                </td>

                <td colspan="5">

                    <?php if ($articuloEditar) { ?>

                        <button type="submit" name="modificar" style="background-color: green;">
                            Guardar cambios
                        </button>

                        <a href="index.php">
                            <button type="button" style="background-color: red;">
                                Cancelar
                            </button>
                        </a>

                    <?php } else { ?>

                        <button type="submit" name="nuevo" style="background-color: green;">
                            Nuevo Artículo
                        </button>

                    <?php } ?>

                </td>

            </form>

        </tr>

    </table>

    <!-- BOTONES DE PAGINACIÓN -->

    <?php if ($pagina > 1) { ?>

        <a href="index.php?pagina=<?php echo $pagina - 1; ?>">
            <button>Anterior</button>
        </a>

    <?php } ?>


    <?php for ($i = 1; $i <= $totalPaginas; $i++) { ?>

        <a href="index.php?pagina=<?php echo $i; ?>">
            <button <?php echo ($pagina == $i) ? 'style="background-color: yellow;"' : ''; ?>>
                <?php echo $i; ?>
            </button>
        </a>

    <?php } ?>


    <?php if ($pagina < $totalPaginas) { ?>

        <a href="index.php?pagina=<?php echo $pagina + 1; ?>">
            <button>Siguiente</button>
        </a>

    <?php } ?>


    <?php if ($articuloMovimiento) { ?>

        <h3>

            <?php

            if ($tipoMovimiento == "entrada") {
                echo "Entrada de mercancía";
            } else {
                echo "Salida de mercancía";
            }

            ?>

        </h3>

        <p>
            Artículo: <?php echo htmlspecialchars($articuloMovimiento['descripcion']); ?>
        </p>

        <p>
            Stock actual: <?php echo htmlspecialchars($articuloMovimiento['stock']); ?>
        </p>

        <form method="POST" action="index.php">

            <input type="hidden" name="codigo"
                value="<?php echo htmlspecialchars($articuloMovimiento['codigo']); ?>">

            <label>Cantidad:</label>

            <input type="number" name="cantidad" min="1" required>

            <?php if ($tipoMovimiento == "entrada") { ?>

                <button type="submit" name="entrada" style="background-color: lightgreen;">
                    Confirmar entrada
                </button>

            <?php } else { ?>

                <button type="submit" name="salida" style="background-color: orange;">
                    Confirmar salida
                </button>

            <?php } ?>

            <a href="index.php">
                <button type="button" style="background-color: red;">
                    Cancelar
                </button>
            </a>

        </form>

    <?php } ?>

</body>

</html>
