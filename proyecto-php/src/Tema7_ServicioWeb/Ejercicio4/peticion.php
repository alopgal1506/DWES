<?php
/*Dirección del servicio */
$url = 'http://localhost/Tema7_ServicioWeb/Ejercicio4/conversor.php';
/*Indica si la petición es una acción (matricular) o una consulta */
$esAccion = false;

if(isset($_POST['accion']) && $_POST['accion'] === 'borrar') {

    $esAccion = true;

    $titulo = 'Borrar alumno ' . $_POST['alumno'];

    $contexto = stream_context_create(['http' => [
        'method'        => 'DELETE',
        'header'        => 'Content-type: application/x-www-form-urlencoded',
        'content'       => http_build_query([
            'alumno' => $_POST['alumno']
        ]),
        'ignore_errors' => true,
    ]]);

    $data = @file_get_contents($url, false, $contexto);

/*Matriculación de un alumno en una asignatura. */
}elseif (isset($_POST['alumno']) && isset($_POST['asignatura'])) {
    /*MATRICULAR: se envía al servicio por POST, con los datos en el cuerpo */
    $esAccion = true;
    $titulo = 'Matricular al alumno ' . $_POST['alumno'] . ' en la asignatura ' . $_POST['asignatura'];
    $contexto = stream_context_create(['http' => [
        'method'        => 'PUT',
        'header'        => 'Content-type: application/x-www-form-urlencoded',
        'content'       => http_build_query([
            'alumno'     => $_POST['alumno'],
            'asignatura' => $_POST['asignatura'],
        ]),
        'ignore_errors' => true,
    ]]);
    $data = @file_get_contents($url, false, $contexto);

} else {
    /*CONSULTAS: se envían al servicio por GET, con el valor en la URL */
    if (isset($_POST['grupo'])) {
        $parametros = '?grupo=' . urlencode($_POST['grupo']);
        $titulo = 'Alumnos del grupo ' . $_POST['grupo'];
    } elseif (isset($_POST['cadena'])) {
        $parametros = '?cadena=' . urlencode($_POST['cadena']);
        $titulo = 'Alumnos cuyo nombre contiene "' . $_POST['cadena'] . '"';
    } elseif (isset($_POST['alumno'])) {
        $parametros = '?alumno=' . urlencode($_POST['alumno']);
        $titulo = 'Asignaturas del alumno ' . $_POST['alumno'];
    } else {
        header('Location: index.php');
        exit;
    }

    /*Aunque el servicio responda con un error (400, 405...), 
    PHP te entregue igualmente el contenido de la respuesta. */
    $contexto = stream_context_create(['http' => ['ignore_errors' => true]]);
    /*Une la URL y los parámetros, */
    $data = @file_get_contents($url . $parametros, false, $contexto);
}

/*Comprueba si hubo algún error en la lectura */
if ($data === false || !isset($http_response_header)) {
    $codEstado = 500;
    $mensaje = 'NO SE PUDO CONECTAR CON EL SERVICIO';
    $respuesta = null;
} else {
    // Primera línea de la cabecera: "HTTP/1.1 200 OK"
    $codEstado = substr($http_response_header[0], 9, 3);
    $mensaje = substr($http_response_header[0], 13);
    $respuesta = json_decode($data);
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Resultado</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 30px; }
        table { border-collapse: collapse; margin-bottom: 20px; }
        th, td { border: 1px solid #999; padding: 6px 12px; text-align: left; }
        th { background: #eee; }
    </style>
</head>
<body>
    <h1><?= htmlspecialchars($titulo) ?></h1>

    <?php if (!$esAccion && $codEstado == 200 && $respuesta && is_array($respuesta->datos) && count($respuesta->datos) > 0): ?>
        <!-- Las columnas se sacan de los nombres de las claves del primer resultado -->
        <table>
            <thead>
                <tr>
                    <?php foreach (array_keys(get_object_vars($respuesta->datos[0])) as $columna): ?>
                        <th><?= htmlspecialchars($columna) ?></th>
                    <?php endforeach; ?>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($respuesta->datos as $fila): ?>
                    <tr>
                        <?php foreach ($fila as $valor): ?>
                            <td><?= htmlspecialchars((string)$valor) ?></td>
                        <?php endforeach; ?>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php else: ?>
        <!-- Errores y resultado de las acciones: código y mensaje -->
        <p>STATUS: <?= htmlspecialchars($codEstado) ?></p>
        <p><?= htmlspecialchars($mensaje) ?></p>
    <?php endif; ?>

    <a href="index.php">Volver</a>
</body>
</html>