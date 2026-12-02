<?php try {
    $conexion = new mysqli("mysql_db", "root", "root", "escuela");
    $conexion->set_charset("utf8");
} catch (mysqli_sql_exception $e) {
    die("Error de conexión: " . $e->getMessage());
}
$dia = $_POST['dia'] ?? '';
$hora = $_POST['hora'] ?? '';
$asignatura = $_POST['asignatura'] ?? '';
$horasPermitidas = ['primera', 'segunda', 'tercera', 'cuarta', 'quinta', 'sexta'];
$asignaturas = ['Matemáticas',     'Lengua',     'Inglés',     'Historia',     'Biología',     'Física'];
$diasPermitidos = ['Lunes', 'Martes', 'Miércoles', 'Jueves', 'Viernes'];
if (!in_array($hora, $horasPermitidas) ||     !in_array($dia, $diasPermitidos) ||     !in_array($asignatura, $asignaturas)) {
    die("Datos incorrectos");
}
$consulta = $conexion->prepare("UPDATE horario SET $hora = ? WHERE dia = ?");
$consulta->bind_param("ss", $asignatura, $dia);
$consulta->execute();
header("Location: index.php");
exit;
