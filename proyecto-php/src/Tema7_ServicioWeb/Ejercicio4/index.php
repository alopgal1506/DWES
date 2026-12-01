<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Matriculaciones</title>
</head>

<body>
    <h1>Matriculaciones</h1>

    <h2>Consultas</h2>

    <form action="peticion.php" method="post">
        <h3>Alumnos de un grupo</h3>
        Grupo <input type="text" name="grupo" required>
        <input type="submit" value="Consultar">
    </form>

    <form action="peticion.php" method="post">
        <h3>Alumnos cuyo nombre contenga una cadena</h3>
        Cadena <input type="text" name="cadena" required>
        <input type="submit" value="Consultar">
    </form>

    <form action="peticion.php" method="post">
        <h3>Asignaturas de un alumno</h3>
        Alumno (matrícula) <input type="text" name="alumno" required>
        <input type="submit" value="Consultar">
    </form>

    <h2>Acciones</h2>

    <form action="peticion.php" method="post">
        <h3>Matricular un alumno en una asignatura</h3>
        Alumno (matrícula) <input type="text" name="alumno" required>
        Asignatura (código) <input type="text" name="asignatura" required>
        <input type="submit" value="Matricular">
    </form>

    <form action="peticion.php" method="post">
        <h3>Borrar un alumno</h3>
        Alumno (matrícula) <input type="text" name="alumno" required>
        <input type="hidden" name="accion" value="borrar">
        <input type="submit" value="Borrar">
    </form>
</body>

</html>