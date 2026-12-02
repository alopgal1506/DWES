<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Gestión de alumnos</title>
<style>
    body { font-family: Arial, sans-serif; max-width: 700px; margin: 30px auto; }
    form { border: 1px solid #ccc; padding: 15px; margin-bottom: 20px; border-radius: 6px; }
    input, select { margin: 4px; padding: 4px; }
</style>
</head>
<body>
<h1>Gestión de alumnos</h1>

<!-- INSERT (POST) -->
<form action="peticion.php" method="post">
    <h2>Nuevo alumno</h2>
    Nombre: <input type="text" name="nombre" required>
    Nota: <input type="number" name="nota" min="0" max="10" step="0.1" required><br>
    Módulo:
    <select name="modulo">
        <option value="DWES">DWES</option>
        <option value="DWEC">DWEC</option>
        <option value="DIW">DIW</option>
        <option value="DAW">DAW</option>
    </select>
    Grupo:
    <select name="grupo">
        <option value="A">A</option>
        <option value="B">B</option>
        <option value="C">C</option>
    </select>
    <input type="submit" name="insertar" value="Guardar">
</form>

<!-- SELECT con filtros (GET) -->
<form action="peticion.php" method="get">
    <h2>Consultar alumnos</h2>
    Nombre contiene: <input type="text" name="nombre">
    Módulo:
    <select name="modulo">
        <option value="">Todos</option>
        <option value="DWES">DWES</option>
        <option value="DWEC">DWEC</option>
        <option value="DIW">DIW</option>
        <option value="DAW">DAW</option>
    </select>
    Grupo:
    <select name="grupo">
        <option value="">Todos</option>
        <option value="A">A</option>
        <option value="B">B</option>
        <option value="C">C</option>
    </select>
    Nota mínima: <input type="number" name="min" min="0" max="10" step="0.1">
    <input type="submit" name="consultar" value="Consultar">
</form>

<!-- UPDATE (PUT) -->
<form action="peticion.php" method="post">
    <h2>Modificar nota</h2>
    Nombre: <input type="text" name="nombre" required>
    Nueva nota: <input type="number" name="nota" min="0" max="10" step="0.1" required>
    <input type="submit" name="modificar" value="Modificar">
</form>

<!-- DELETE -->
<form action="peticion.php" method="post">
    <h2>Borrar alumno</h2>
    Nombre: <input type="text" name="nombre" required>
    <input type="submit" name="borrar" value="Borrar">
</form>
</body>
</html>
