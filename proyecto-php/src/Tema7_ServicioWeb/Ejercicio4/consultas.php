<?php

// Conexión con la base de datos
$conexion = new PDO(
    "mysql:host=mysql_db;dbname=centro;charset=utf8mb4",
    "root",
    "root"
);

$conexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);


// Recoger el método de la petición
$metodo = $_SERVER['REQUEST_METHOD'];

$codEstado = 200;
$mensaje = "OK";
$devolver = [];

if ($metodo == 'GET') {

    // Alumnos de un grupo
    if (isset($_REQUEST['curso'])) {
        $consulta = $conexion->prepare("SELECT * FROM alumno WHERE curso = ?");
        $consulta->execute([$_REQUEST['curso']]);
        $alumnos = $consulta->fetchAll(PDO::FETCH_ASSOC);
    }

    // Alumnos cuyo nombre contiene la cadena
    else if (isset($_REQUEST['nombre'])) {
        $consulta = $conexion->prepare("SELECT * FROM alumno WHERE nombre LIKE ?");
        $consulta->execute(["%" . $_REQUEST['nombre'] . "%"]);
        $alumnos = $consulta->fetchAll(PDO::FETCH_ASSOC);
    }

    // Asignaturas de un alumno
    else if (isset($_REQUEST['matricula'])) {
        $consulta = $conexion->prepare(
            "SELECT asignatura.*
             FROM asignatura
             INNER JOIN matricula_asignatura
             ON asignatura.codigo = matricula_asignatura.codigo
             WHERE matricula_asignatura.matricula = ?"
        );
        $consulta->execute([$_REQUEST['matricula']]);
        $asignaturas = $consulta->fetchAll(PDO::FETCH_ASSOC);
        $alumnos = $asignaturas;
    }
    // Comprobar si se han encontrado resultados
    if (count($alumnos) == 0) {

        $mensaje = "NO SE HAN ENCONTRADO RESULTADOS";
        $codEstado = 404;

    } else {

        $devolver = $alumnos;

    }

}

else if ($metodo == 'POST') {

    // Matricular alumno en una asignatura
    $consulta = $conexion->prepare(
        "SELECT * FROM matricula_asignatura
         WHERE matricula = ? AND codigo = ?"
    );
    $consulta->execute([
        $_REQUEST['matricula'],
        $_REQUEST['codigo']
    ]);
    $matriculaExistente = $consulta->fetch(PDO::FETCH_ASSOC);
    if ($matriculaExistente) {
        $mensaje = "EL ALUMNO YA ESTÁ MATRICULADO EN ESTA ASIGNATURA";
        $codEstado = 409;
    } else {
        $consulta = $conexion->prepare(
            "INSERT INTO matricula_asignatura (matricula, codigo)
             VALUES (?, ?)"
        );
        $consulta->execute([
            $_REQUEST['matricula'],
            $_REQUEST['codigo']
        ]);
        $mensaje = "ALUMNO MATRICULADO CORRECTAMENTE";
        $codEstado = 200;
    }
}
else if ($metodo == 'DELETE') {

    // Recoger parámetros enviados por DELETE
    parse_str(file_get_contents("php://input"), $parametros);

    // Buscar alumno
    $consulta = $conexion->prepare(
        "SELECT * FROM alumno WHERE matricula = ?"
    );

    $consulta->execute([$parametros['matricula']]);

    $alumno = $consulta->fetch(PDO::FETCH_ASSOC);


    if ($alumno) {

        // Borrar alumno
        $consulta = $conexion->prepare(
            "DELETE FROM alumno WHERE matricula = ?"
        );

        $consulta->execute([$parametros['matricula']]);

        $mensaje = "ALUMNO BORRADO CORRECTAMENTE";
        $codEstado = 200;

    } else {

        $mensaje = "ALUMNO NO ENCONTRADO";
        $codEstado = 404;

    }

}


// =========================
// PUT
// =========================

else if ($metodo == 'PUT') {

    // Recoger parámetros enviados por PUT
    parse_str(file_get_contents("php://input"), $parametros);

    // Buscar alumno
    $consulta = $conexion->prepare(
        "SELECT * FROM alumno WHERE matricula = ?"
    );

    $consulta->execute([$parametros['matricula']]);

    $alumno = $consulta->fetch(PDO::FETCH_ASSOC);


    if ($alumno) {

        // Cambiar el curso
        $consulta = $conexion->prepare(
            "UPDATE alumno SET curso = ? WHERE matricula = ?"
        );

        $consulta->execute([
            $parametros['curso'],
            $parametros['matricula']
        ]);

        $mensaje = "GRUPO CAMBIADO CORRECTAMENTE";
        $codEstado = 200;

    } else {

        $mensaje = "ALUMNO NO ENCONTRADO";
        $codEstado = 404;

    }

}
// Devolver estado, mensaje y datos
setCabecera($codEstado, $mensaje);

echo json_encode($devolver);


// Función para establecer la cabecera
function setCabecera($codEstado, $mensaje) {

    header("HTTP/1.1 $codEstado $mensaje");

    header("Content-Type: application/json;charset=utf-8");

}

?>