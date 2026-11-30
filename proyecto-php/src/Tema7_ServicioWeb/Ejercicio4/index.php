<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="estilos.css" type="text/css">
    <title>Consulta de alumnos</title>
</head>
<body>

<h1>Consulta de alumnos</h1>

<div class="contenedor">

    <form action="peticion.php" method="post">
        <h2>Alumnos de un grupo</h2>

        Grupo:
        <input type="number" name="curso" required>

        <input type="submit" name="filtraCurso" value="Filtrar">
    </form>

    <hr>

    <form action="peticion.php" method="post">
        <h2>Buscar alumnos por nombre</h2>

        Nombre:
        <input type="text" name="nombre" required>

        <input type="submit" name="filtraNombre" value="Buscar">
    </form>

    <hr>

    <form action="peticion.php" method="post">
        <h2>Asignaturas de un alumno</h2>

        Matrícula:
        <input type="text" name="matricula" required>

        <input type="submit" name="filtraAsignaturas" value="Consultar">
    </form>

    <hr>

    <form action="peticion.php" method="post">
        <h2>Matricular alumno en una asignatura</h2>

        Matrícula:
        <input type="text" name="matricula" required>

        Código de asignatura:
        <input type="number" name="codigo" required>

        <input type="submit" name="matricular" value="Matricular">
    </form>

    <hr>

    <form action="peticion.php" method="post">
        <h2>Cambiar grupo de un alumno</h2>

        Matrícula:
        <input type="text" name="matricula" required>

        Nuevo grupo:
        <input type="number" name="curso" required>

        <input type="submit" name="cambiarCurso" value="Cambiar grupo">
    </form>

    <hr>

    <form action="peticion.php" method="post">
        <h2>Borrar alumno</h2>

        Matrícula:
        <input type="text" name="matricula" required>

        <input type="submit" name="borrar" value="Borrar">
    </form>

    <hr>

</div>

</body>
</html>