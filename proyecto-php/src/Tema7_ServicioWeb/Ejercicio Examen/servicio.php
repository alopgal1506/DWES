<?php
// SERVICIO WEB: recibe peticiones GET, POST, PUT y DELETE y responde en JSON
include_once 'Alumno.php';

$metodo = $_SERVER['REQUEST_METHOD'];
$codEstado = 200;
$mensaje = "OK";
$devolver = [];

if ($metodo == 'GET') {
    // SELECT con filtros opcionales
    $alumnos = Alumno::select($_GET['nombre'] ?? null, $_GET['modulo'] ?? null,
                              $_GET['grupo'] ?? null, $_GET['min'] ?? null);
    if (count($alumnos) == 0) {
        $codEstado = 404;
        $mensaje = "ALUMNO NO ENCONTRADO";
    } else {
        foreach ($alumnos as $a) {
            $devolver[] = $a->toArray();
        }
    }

} else if ($metodo == 'POST') {
    // INSERT
    $alumno = new Alumno($_REQUEST['nombre'], $_REQUEST['nota'],
                         $_REQUEST['modulo'], $_REQUEST['grupo']);
    if ($alumno->insert()) {
        $mensaje = "ALUMNO INSERTADO CORRECTAMENTE";
    } else {
        $codEstado = 409;
        $mensaje = "CONFLICTO, ALUMNO CON MISMO NOMBRE";
    }

} else if ($metodo == 'PUT') {
    // UPDATE: en PUT no existe $_REQUEST, se parsea php://input
    parse_str(file_get_contents("php://input"), $p);
    $alumno = Alumno::getAlumnoByNombre($p['nombre']);
    if ($alumno) {
        $alumno->setNota($p['nota']);
        $alumno->update();
        $mensaje = "ALUMNO MODIFICADO CORRECTAMENTE";
    } else {
        $codEstado = 404;
        $mensaje = "ALUMNO NO ENCONTRADO";
    }

} else if ($metodo == 'DELETE') {
    // DELETE
    parse_str(file_get_contents("php://input"), $p);
    $alumno = new Alumno($p['nombre']);
    if ($alumno->delete()) {
        $mensaje = "ALUMNO BORRADO CORRECTAMENTE";
    } else {
        $codEstado = 404;
        $mensaje = "ALUMNO NO ENCONTRADO";
    }
}

header("HTTP/1.1 $codEstado $mensaje");
header("Content-Type: application/json;charset=utf-8");
echo json_encode($devolver);
