<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mantenimiento de Libros</title>
</head>

<body>
    <h1>Mantenimiento de Libros</h1>

    <form id="formulario" action="controlador.php" method="post"></form>

    <table border="1">
        <tr>
            <th>Id</th>
            <th>Título</th>
            <th>Autor</th>
            <th>Editorial</th>
            <th>Año</th>
            <th></th>
            <th></th>
        </tr>
        <?php foreach ($libros as $libro): ?>
            <tr>
                <td><?= htmlspecialchars($libro->getId()) ?></td>
                <td><?= htmlspecialchars($libro->getTitulo()) ?></td>
                <td><?= htmlspecialchars($libro->getAutor()) ?></td>
                <td><?= htmlspecialchars($libro->getEditorial()) ?></td>
                <td><?= htmlspecialchars($libro->getAnio()) ?></td>
                <td>
                    <form action="controlador.php" method="post" onsubmit="return confirm('¿Seguro que quieres eliminar el libro con id <?= (int)$libro->getId() ?>?');">
                        <input type="hidden" name="id" value="<?= htmlspecialchars($libro->getId()) ?>">
                        <button style="background-color: #eb4d25; color: white;" type="submit" name="eliminar">Eliminar</button>
                    </form>
                </td>
                <td>
                    <a href="controlador.php?id=<?= urlencode($libro->getId()) ?>">
                        <button style="background-color: #ebd725; color: white;" type="button">Modificar</button>
                    </a>
                </td>
            </tr>
        <?php endforeach; ?>

        <tr>
            <?php if ($editar): ?>
                <td>
                    <input form="formulario" type="hidden" name="anio" value="<?= htmlspecialchars($editar->getAnio()) ?>">
                    <input form="formulario" type="text" name="id" value="<?= htmlspecialchars($editar->getId()) ?>" readonly>
                </td>
                <td><input form="formulario" type="text" name="titulo" value="<?= htmlspecialchars($editar->getTitulo()) ?>"></td>
                <td><input form="formulario" type="text" name="autor" value="<?= htmlspecialchars($editar->getAutor()) ?>"></td>
                <td><input form="formulario" type="text" name="editorial" value="<?= htmlspecialchars($editar->getEditorial()) ?>"></td>
                <td><?= htmlspecialchars($editar->getAnio()) ?></td>
                <td><button form="formulario" style="background-color: #5aeb25; color: white;" type="submit" name="actualizar">Guardar</button></td>
                <td><a href="controlador.php"><button type="button" style="background-color: #eb4d25; color: white;">Cancelar</button></a></td>

            <?php else: ?>
                <td>
                    <a href="../Vista/insertar.php">
                        <button style="background-color: #5aeb25; color: white;" type="button">Insertar Nuevo Libro</button>
                    </a></td>
            <?php endif; ?>
        </tr>
    </table>

    <?php if ($error): ?>
        <p style="color:red"><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>

</body>

</html>