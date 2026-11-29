<?php
/*Crea una aplicación web que permita hacer listado, alta, baja y modificación sobre la tabla cliente de la base
de datos banco.
• Para realizar el listado bastará un SELECT, tal y como se ha visto en los ejemplos.
• El alta se realizará mediante un formulario donde se especificarán todos los campos del nuevo registro. Luego
esos datos se enviarán a una página que ejecutará INSERT.
• Para realizar una baja, se mostrará un botón que ejecutará DELETE.
• La modificación se realiza mediante UPDATE. */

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

    $sql = "UPDATE cliente SET nombre=?, direccion=?, telefono=? WHERE DNI=?";

    $stmt = $conexion->prepare($sql);
    $stmt->bind_param("ssss", $nombre, $direccion, $telefono, $dni);

    $stmt->execute();

    header("Location: index.php");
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


// LISTAR CLIENTES
$resultado = $conexion->query("SELECT * FROM cliente");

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

                <td>
                    <a href="eliminar.php?dni=<?php echo urlencode($fila['DNI']); ?>">
                        <button class="eliminar" style="background-color: red;">Eliminar</button>
                    </a>
                </td>

                <td>
                    <a href="index.php?editar=<?php echo urlencode($fila['DNI']); ?>">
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
                            Nuevo cliente
                        </button>

                    <?php } ?>

                </td>

            </form>

        </tr>

    </table>

</body>
</html>