<?php try {
    $conexion = new mysqli("mysql_db", "root", "root", "escuela");
    $conexion->set_charset("utf8");
} catch (mysqli_sql_exception $e) {
    die("Error de conexión: " . $e->getMessage());
}
$dia = $_GET['dia'] ?? '';
$hora = $_GET['hora'] ?? '';
$horasPermitidas = ['primera', 'segunda', 'tercera', 'cuarta', 'quinta', 'sexta'];
if (!in_array($hora, $horasPermitidas)) {
    die("Hora incorrecta");
}
$consulta = $conexion->prepare("SELECT * FROM horario WHERE dia = ?");
$consulta->bind_param("s", $dia);
$consulta->execute();
$resultado = $consulta->get_result();
$fila = $resultado->fetch_assoc();
if (!$fila) {
    die("Día no encontrado");
}
$asignaturaActual = $fila[$hora];
$asignaturas = ['Matemáticas',     'Lengua',     'Inglés',     'Historia',     'Biología',     'Física'];  ?>

<!DOCTYPE html>

<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Modificar horario</title>
</head>

<body>

    <h1>Modificar asignatura</h1>

    <p>Día: <?php echo htmlspecialchars($dia); ?></p>

    <p>Hora: <?php echo htmlspecialchars($hora); ?></p>

    <p>Asignatura actual: <?php echo htmlspecialchars($asignaturaActual); ?></p>

    <form action="actualizar.php" method="POST">

        <input type="hidden" name="dia" value="<?php echo htmlspecialchars($dia); ?>">

        <input type="hidden" name="hora" value="<?php echo htmlspecialchars($hora); ?>">

        <label>Selecciona una asignatura:</label>

        <select name="asignatura">

            <?php foreach ($asignaturas as $asignatura) { ?>

                <option value="<?php echo htmlspecialchars($asignatura); ?>"
                    <?php if ($asignatura == $asignaturaActual) echo "selected"; ?>>

                    <?php echo htmlspecialchars($asignatura); ?>

                </option>

            <?php } ?>

        </select>

        <br><br>

        <button type="submit">Grabar</button>

    </form>

    <br>

    <a href="index.php">Volver</a>

</body>

</html>