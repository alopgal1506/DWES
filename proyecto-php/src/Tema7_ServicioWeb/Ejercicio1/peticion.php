<?php
/*Dirección del servicio */
$url = 'http://localhost/Tema7_ServicioWeb/Ejercicio1/conversor.php';

/*Comprobamos que se han enviado los datos y creamos para pasarle el valor  */
if (isset($_POST['euros'])) {
    $parametros = '?euros=' . urlencode($_POST['euros']);
} elseif (isset($_POST['pesetas'])) {
    $parametros = '?pesetas=' . urlencode($_POST['pesetas']);
} else {
    header('Location: index.php');
    exit;
}

 
/*Aunque el servicio responda con un error (400, 405...), 
PHP te entregue igualmente el contenido de la respuesta. */
$contexto = stream_context_create(['http' => ['ignore_errors' => true]]);
/*Une la URL y los parámetros, */
$data = @file_get_contents($url . $parametros, false, $contexto);
 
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
    <title>Resultado</title>
</head>
<body>
    <h1>Resultado</h1>
    <?php if ($codEstado == 200 && $respuesta): ?>
        <p>
            /*Extraemos la inforación de conversor donde hemoss creado nuestro json */
            <?= htmlspecialchars($respuesta->datos->euros) ?> euros =
            <?= htmlspecialchars($respuesta->datos->pesetas) ?> pesetas
        </p>
    <?php else: ?>
        <p>STATUS: <?= htmlspecialchars($codEstado) ?></p>
        <p><?= htmlspecialchars($mensaje) ?></p>
    <?php endif; ?>
    <a href="index.php">Volver</a>
</body>
</html>