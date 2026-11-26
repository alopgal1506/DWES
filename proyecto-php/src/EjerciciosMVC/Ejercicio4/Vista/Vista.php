<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mantenimiento de Alumnos</title>
</head>

<body>
    <h1>Mantenimiento de Alumnos</h1>

    <form id="formulario" action="Controlador.php" method="post"></form>

    <table border="1">
        <tr>
            <th>Matricula</th>
            <th>Nombre</th>
            <th>Apellidos</th>
            <th>Curso</th>
            <th></th>
            <th></th>
        </tr>

        <?php foreach ($alumnos as $alumno): ?>
            <tr>
                <td><?= htmlspecialchars($alumno->getMatricula()) ?></td>
                <td><?= htmlspecialchars($alumno->getNombre()) ?></td>
                <td><?= htmlspecialchars($alumno->getApellidos()) ?></td>
                <td><?= htmlspecialchars($alumno->getCurso()) ?></td>
                <td>
                    <form action="Controlador.php" method="post" onsubmit="return confirm('¿Seguro que quieres eliminar el alumno con matricula <?= (int)$alumno->getMatricula() ?>?');">
                        <input type="hidden" name="matricula" value="<?= htmlspecialchars($alumno->getMatricula()) ?>">
                        <input type="hidden" name="pagina" value="<?= $pagina ?>">
                        <button style="background-color: #eb4d25; color: white;" type="submit" name="eliminar">Eliminar</button>
                    </form>
                </td>
                <td>
                   <a href="Controlador.php?matricula=<?= urlencode($alumno->getMatricula()) ?>&pagina=<?= $pagina ?>">
                        <button style="background-color: #ebd725; color: white;" type="button">Modificar</button>
                    </a>
                </td>
            </tr>
        <?php endforeach; ?>

        <tr>
            <?php if ($editar): ?>
                <td>
                    <input form="formulario" type="hidden" name="pagina" value="<?= $pagina ?>">
                    <input form="formulario" type="text" name="matricula" value="<?= htmlspecialchars($editar->getMatricula()) ?>" readonly>
                </td>
                <td><input form="formulario" type="text" name="nombre" value="<?= htmlspecialchars($editar->getNombre()) ?>"></td>
                <td><input form="formulario" type="text" name="apellidos" value="<?= htmlspecialchars($editar->getApellidos()) ?>">
                <td><input form="formulario" type="text" name="curso" value="<?= htmlspecialchars($editar->getCurso()) ?>"></td>
                <td><button form="formulario" style="background-color: #5aeb25; color: white;" type="submit" name="actualizar">Guardar</button></td>
                <td><a href="Controlador.php?pagina=<?= $pagina ?>"><button type="button" style="background-color: #eb4d25; color: white;">Cancelar</button></a></td>


            <?php else: ?>
                <td><input form="formulario" type="text" name="matricula"></td>
                <td><input form="formulario" type="text" name="nombre"></td>
                <td><input form="formulario" type="text" name="apellidos"></td>
                <td><input form="formulario" type="text" name="curso"></td>
                <td><button form="formulario" style="background-color: #5aeb25; color: white;" type="submit" name="insertar">Insertar</button></td>
            <?php endif; ?>
        </tr>
    </table>

    <?php if ($error): ?>
        <p style="color:red"><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>

    <?php if ($totalPaginas > 1): ?>
        <p>
            <?php if ($pagina > 1): ?>
                <a href="Controlador.php?pagina=<?= $pagina - 1 ?>">&laquo; Anterior</a>
            <?php endif; ?>

            <?php for ($i = 1; $i <= $totalPaginas; $i++): ?>
                <?php if ($i === $pagina): ?>
                    <strong><?= $i ?></strong>
                <?php else: ?>
                    <a href="Controlador.php?pagina=<?= $i ?>"><?= $i ?></a>
                <?php endif; ?>
            <?php endfor; ?>

            <?php if ($pagina < $totalPaginas): ?>
                <a href="Controlador.php?pagina=<?= $pagina + 1 ?>">Siguiente &raquo;</a>
            <?php endif; ?>
        </p>
    <?php endif; ?>
</body>

</html>