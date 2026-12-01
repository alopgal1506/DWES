<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nuevo Artículo</title>
</head>

<body>
    <h1>Insertar Nuevo Artículo</h1>

    <form action="../Controlador/controlador.php" method="post">
        <p>
            <label for="titulo">Título:</label><br>
            <input type="text" id="titulo" name="titulo" required>
        </p>

        <p>
            <label for="contenido">Contenido:</label><br>
            <textarea id="contenido" name="contenido" rows="5" cols="40" required></textarea>
        </p>

        <button style="background-color: #5aeb25; color: white;" type="submit" name="insertar">Guardar Artículo</button>
        
        <a href="../Controlador/controlador.php">
            <button style="background-color: #eb4d25; color: white;" type="button">Cancelar</button>
        </a>
    </form>

</body>

</html>