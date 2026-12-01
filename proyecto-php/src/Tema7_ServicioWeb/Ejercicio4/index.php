<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Matriculaciones</title>
</head>
<body>
    <h1>Matriculaciones</h1>

    <form action="peticion.php" method="post">
        <h2>Alumnos de un grupo</h2>
        Grupo <input type="number" name="grupo" step="any" required>
        <input type="submit" value="Convertir">
    </form>
    <form action="peticion.php" method="post">
        <h2>Alumnos cuyo nombre contenga una cadena</h2>
        Cadena <input type="number" name="cadena" step="any" required>
        <input type="submit" value="Convertir">
    </form>

    <form action="peticion.php" method="post">
        <h2>Asignaturas de un alumno</h2>
        Alumno <input type="number" name="alumno" step="any" required>
        <input type="submit" value="Convertir">
    </form>
</body>
</html>