<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Conversor euros - pesetas</title>
</head>
<body>
    <h1>Conversor euros - pesetas</h1>

    <form action="peticion.php" method="post">
        <h2>De euros a pesetas</h2>
        Euros <input type="number" name="euros" step="any" required>
        <input type="submit" value="Convertir">
    </form>

    <form action="peticion.php" method="post">
        <h2>De pesetas a euros</h2>
        Pesetas <input type="number" name="pesetas" step="any" required>
        <input type="submit" value="Convertir">
    </form>
</body>
</html>