<?php

/*Variables de respuestas */
$codEstado = 200;
$mensaje = 'OK';
$datos = null;

/*Creamos la conexión a la base de datos */
try {
    $conexion = new mysqli("mysql_db", "root", "root", "escuela");
    $conexion->set_charset("utf8");

} catch (mysqli_sql_exception $e) {
    die("Error de conexión: " . $e->getMessage());
}


/*Comprobamos que ha llegado el metodo post */
if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    $codEstado = 405;
    $mensaje = 'METODO NO PERMITIDO';
/*Que no se han pasado tres parámetros */
} elseif (isset($_GET['grupo']) && isset($_GET['cadena']) && isset($_GET['alumno'])) {
    $codEstado = 400;
    $mensaje = 'INDICA SOLO UN PARAMETRO: grupos, pesetas o alumno';
/*Que solo ha llegado un parametro */
} elseif (isset($_GET['grupo'])) {
    $sql = "SELECT * FROM alumno WHERE curso=?";
    $stmt = $conexion->prepare($sql);
    $stmt->bind_param("s", $_GET['grupo']);
    $stmt->execute();

    $resultado = $stmt->get_result();
    $alumnos = $resultado->fetch_all();
    $stmt->close();

    if (count($alumnos) === 0) {
        $codEstado = 404;
        $mensaje = 'GRUPO SIN ALUMNOS O NO EXISTENTE';
    } else {
        $datos = $alumnos;
    }
   
} elseif (isset($_GET['cadena'])) {
    $sql = "SELECT * FROM alumno WHERE nombre=?";
    $stmt = $conexion->prepare($sql);

   
} elseif (isset($_GET['alumno'])) {
   
}else {
    $codEstado = 400;
    $mensaje = 'FALTA PARAMETRO: euros o pesetas';
}
/*Enviamos los datos */
header("HTTP/1.1 $codEstado $mensaje");
header('Content-Type: application/json; charset=utf-8');
echo json_encode(
    ['codigo' => $codEstado, 'mensaje' => $mensaje, 'datos' => $datos],
    JSON_UNESCAPED_UNICODE
);