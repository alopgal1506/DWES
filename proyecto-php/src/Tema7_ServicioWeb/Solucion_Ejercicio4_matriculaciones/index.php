<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Servicio web de alumnos</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>
<h1>Servicio web de matriculaciones</h1>
<div class="contenedor">
    <form action="peticion.php" method="post">
        <h2>Alumnos de un grupo</h2>
        Curso <input type="number" name="curso" min="1" required>
        <input type="submit" name="filtraCurso" value="Consultar">
    </form>
    <hr>
    <form action="peticion.php" method="post">
        <h2>Buscar alumnos por nombre</h2>
        Nombre <input type="text" name="nombre" required>
        <input type="submit" name="filtraNombre" value="Buscar">
    </form>
    <hr>
    <form action="peticion.php" method="post">
        <h2>Asignaturas de un alumno</h2>
        Matrícula <input type="text" name="matricula" maxlength="6" required>
        <input type="submit" name="filtraAsignaturas" value="Consultar">
    </form>
    <hr>
    <form action="peticion.php" method="post">
        <h2>Matricular alumno en asignatura</h2>
        Matrícula <input type="text" name="matricula" maxlength="6" required>
        Código asignatura <input type="number" name="codigo" min="1" required>
        <input type="submit" name="matricular" value="Matricular">
    </form>
    <hr>
    <form action="peticion.php" method="post">
        <h2>Cambiar de grupo a un alumno</h2>
        Matrícula <input type="text" name="matricula" maxlength="6" required>
        Nuevo curso <input type="number" name="curso" min="1" required>
        <input type="submit" name="cambiarCurso" value="Cambiar curso">
    </form>
    <hr>
    <form action="peticion.php" method="post">
        <h2>Borrar alumno</h2>
        Matrícula <input type="text" name="matricula" maxlength="6" required>
        <input type="submit" name="borrar" value="Borrar alumno">
    </form>
</div>
</body>
</html>
