<?php
/**
 * SERVICIO WEB: conversor de euros a pesetas y de pesetas a euros
 *
 * Ejemplos:
 *   conversor.php?euros=10       -> convierte 10 euros a pesetas
 *   conversor.php?pesetas=1000   -> convierte 1000 pesetas a euros
 *
 * Devuelve un JSON: { "codigo": 200, "mensaje": "OK", "datos": {...} }
 */
const PESETAS_POR_EURO = 166.386;

/*Variables de respuestas */
$codEstado = 200;
$mensaje = 'OK';
$datos = null;

/*Comprobamos que ha llegado el metodo post */
if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    $codEstado = 405;
    $mensaje = 'METODO NO PERMITIDO';
/*Que no se han pasado dos parámetros */
} elseif (isset($_GET['euros']) && isset($_GET['pesetas'])) {
    $codEstado = 400;
    $mensaje = 'INDICA SOLO UN PARAMETRO: euros o pesetas';
/*Que solo ha llegado un parametro */
} elseif (isset($_GET['euros']) || isset($_GET['pesetas'])) {
    $esEuros = isset($_GET['euros']);
    $cantidad = $esEuros ? $_GET['euros'] : $_GET['pesetas'];/*Comprueba cual de las dos se han pasado */
    /*Comprobamos que es un número y que la cantidad sea mayor de 0 */
    if (!is_numeric($cantidad) || $cantidad < 0) {
        $codEstado = 400;
        $mensaje = 'LA CANTIDAD DEBE SER UN NUMERO POSITIVO';
        /*Si es euro que te devuelva el valor en pesetas */
    } elseif ($esEuros) {
        $datos = [
            'euros'   => (float)$cantidad,
            'pesetas' => round($cantidad * PESETAS_POR_EURO, 0),
        ];
        /*Si es peseta que te devuelva el valor en euros */
    } else {
        $datos = [
            'pesetas' => (float)$cantidad,
            'euros'   => round($cantidad / PESETAS_POR_EURO, 2),
        ];
    }
    /*Comprobar que no se ha pasado ingún parámetro */
} else {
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