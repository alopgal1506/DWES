<?php

try {
    $conexion = new mysqli("mysql_db", "root", "root", "banco");
    $conexion->set_charset("utf8");
} catch (mysqli_sql_exception $e) {
    die("Error de conexión: " . $e->getMessage());
}


// MODIFICAR CLIENTE
if (isset($_POST['modificar'])) {

    $dni = $_POST['dni'];
    $nombre = $_POST['nombre'];
    $direccion = $_POST['direccion'];
    $telefono = $_POST['telefono'];
    $pagina = $_POST['pagina'];

    $sql = "UPDATE cliente SET nombre=?, direccion=?, telefono=? WHERE DNI=?";

    $stmt = $conexion->prepare($sql);
    $stmt->bind_param("ssss", $nombre, $direccion, $telefono, $dni);

    $stmt->execute();

    header("Location: index.php?pagina=" . $pagina);
    exit();
}


// BUSCAR CLIENTE PARA MODIFICAR
$clienteEditar = null;

if (isset($_GET['editar'])) {

    $dni = $_GET['editar'];

    $sql = "SELECT * FROM cliente WHERE DNI=?";

    $stmt = $conexion->prepare($sql);
    $stmt->bind_param("s", $dni);
    $stmt->execute();

    $resultadoEditar = $stmt->get_result();

    $clienteEditar = $resultadoEditar->fetch_assoc();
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

// Contar todos los clientes
$totalClientes = $conexion->query("SELECT COUNT(*) AS total FROM cliente");
$total = $totalClientes->fetch_assoc()['total'];

// Calcular el número total de páginas
$totalPaginas = ceil($total / $registrosPorPagina);

// Obtener los clientes de la página actual
$resultado = $conexion->query("SELECT * FROM cliente LIMIT $inicio, $registrosPorPagina");

?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Mantenimiento de clientes</title>
</head>

<body>

    <h2>Mantenimiento de clientes</h2>

    <table border="1">

        <tr>
            <th>DNI</th>
            <th>Nombre</th>
            <th>Dirección</th>
            <th>Teléfono</th>
            <th></th>
            <th></th>
        </tr>

        <?php while ($fila = $resultado->fetch_assoc()) { ?>

            <tr>

                <td><?php echo htmlspecialchars($fila['DNI']); ?></td>

                <td><?php echo htmlspecialchars($fila['nombre']); ?></td>

                <td><?php echo htmlspecialchars($fila['direccion']); ?></td>

                <td><?php echo htmlspecialchars($fila['telefono']); ?></td>

                /*Confirmación en el borrado */
                <td>
                    <a href="eliminar.php?dni=<?php echo urlencode($fila['DNI']); ?>&pagina=<?php echo $pagina; ?>"
                        onclick="return confirm('¿Estás seguro de que quieres eliminar este cliente?');">

                        <button class="eliminar" style="background-color: red;">
                            Eliminar
                        </button>

                    </a>
                </td>

                <td>
                    <a href="index.php?editar=<?php echo urlencode($fila['DNI']); ?>&pagina=<?php echo $pagina; ?>">
                        <button class="modificar" style="background-color: yellow;">Modificar</button>
                    </a>
                </td>

            </tr>

        <?php } ?>

        <tr>

            <form method="POST" action="<?php echo $clienteEditar ? 'index.php' : 'insertar.php'; ?>">

                <td>
                    <input type="text" name="dni"
                        value="<?php echo $clienteEditar ? htmlspecialchars($clienteEditar['DNI']) : ''; ?>"
                        <?php echo $clienteEditar ? 'readonly' : ''; ?>
                        required>
                </td>

                <td>
                    <input type="text" name="nombre"
                        value="<?php echo $clienteEditar ? htmlspecialchars($clienteEditar['nombre']) : ''; ?>"
                        required>
                </td>

                <td>
                    <input type="text" name="direccion"
                        value="<?php echo $clienteEditar ? htmlspecialchars($clienteEditar['direccion']) : ''; ?>"
                        required>
                </td>

                <td>
                    <input type="text" name="telefono"
                        value="<?php echo $clienteEditar ? htmlspecialchars($clienteEditar['telefono']) : ''; ?>"
                        required>
                </td>

                <td colspan="2">

                    <?php if ($clienteEditar) { ?>

                        <input type="hidden" name="pagina" value="<?php echo $pagina; ?>">

                        <button type="submit" name="modificar" style="background-color: green;">
                            Guardar cambios
                        </button>

                        <a href="index.php?pagina=<?php echo $pagina; ?>">
                            <button type="button" style="background-color: red;">
                                Cancelar
                            </button>
                        </a>

                    <?php } else { ?>

                        <button type="submit" name="nuevo" style="background-color: green;">
                            Nuevo cliente
                        </button>

                    <?php } ?>

                </td>

            </form>

        </tr>

    </table>

    <br>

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

</body>

</html>