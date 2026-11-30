<?php
// Servicio web que trabaja con la base de datos escuela.
try {
    // Si PHP está en Docker en la misma red que MySQL, usa mysql_db.
    // Si tu docker-compose define el servicio como "db", cambia mysql_db por db.
    $conexion = new PDO("mysql:host=mysql_db;dbname=escuela;charset=utf8mb4", "root", "root");
    $conexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    $codEstado = 500;
    $mensaje = "ERROR DE CONEXIÓN CON LA BASE DE DATOS";
    setCabecera($codEstado, $mensaje);
    echo json_encode([]);
    exit;
}

$metodo = $_SERVER['REQUEST_METHOD'];
$codEstado = 200;
$mensaje = "OK";
$devolver = [];

if ($metodo == 'GET') {
    // Consulta de alumnos de un curso
    if (isset($_REQUEST['curso'])) {
        $consulta = $conexion->prepare("SELECT * FROM alumno WHERE curso = ?");
        $consulta->execute([$_REQUEST['curso']]);
        $alumnos = $consulta->fetchAll(PDO::FETCH_ASSOC);
    // Consulta de alumnos por nombre
    } else if (isset($_REQUEST['nombre'])) {
        $consulta = $conexion->prepare("SELECT * FROM alumno WHERE nombre LIKE ?");
        $consulta->execute(["%" . $_REQUEST['nombre'] . "%"]);
        $alumnos = $consulta->fetchAll(PDO::FETCH_ASSOC);
    // Consulta de asignaturas de un alumno
    } else if (isset($_REQUEST['matricula'])) {
        $consulta = $conexion->prepare("SELECT asignatura.codigo, asignatura.nombre
            FROM asignatura INNER JOIN matricula_asignatura
            ON asignatura.codigo = matricula_asignatura.codigo
            WHERE matricula_asignatura.matricula = ?");
        $consulta->execute([$_REQUEST['matricula']]);
        $alumnos = $consulta->fetchAll(PDO::FETCH_ASSOC);
    } else {
        $alumnos = [];
        $codEstado = 400;
        $mensaje = "FALTA UN PARAMETRO DE CONSULTA";
    }

    if ($codEstado == 200) {
        if (count($alumnos) == 0) {
            $codEstado = 404;
            $mensaje = "NO SE HAN ENCONTRADO RESULTADOS";
        } else {
            $devolver = $alumnos;
        }
    }

} else if ($metodo == 'POST') {
    // Matricular alumno en una asignatura
    if (isset($_REQUEST['matricula']) && isset($_REQUEST['codigo'])) {
        $consulta = $conexion->prepare("SELECT * FROM matricula_asignatura WHERE matricula = ? AND codigo = ?");
        $consulta->execute([$_REQUEST['matricula'], $_REQUEST['codigo']]);

        if ($consulta->rowCount() > 0) {
            $codEstado = 409;
            $mensaje = "EL ALUMNO YA ESTÁ MATRICULADO EN ESA ASIGNATURA";
        } else {
            $consulta = $conexion->prepare("SELECT matricula FROM alumno WHERE matricula = ?");
            $consulta->execute([$_REQUEST['matricula']]);
            $existeAlumno = $consulta->fetch();

            $consulta = $conexion->prepare("SELECT codigo FROM asignatura WHERE codigo = ?");
            $consulta->execute([$_REQUEST['codigo']]);
            $existeAsignatura = $consulta->fetch();

            if (!$existeAlumno || !$existeAsignatura) {
                $codEstado = 404;
                $mensaje = "ALUMNO O ASIGNATURA NO ENCONTRADOS";
            } else {
                $consulta = $conexion->prepare("INSERT INTO matricula_asignatura (matricula, codigo) VALUES (?, ?)");
                $consulta->execute([$_REQUEST['matricula'], $_REQUEST['codigo']]);
                $mensaje = "ALUMNO MATRICULADO CORRECTAMENTE";
            }
        }
    } else {
        $codEstado = 400;
        $mensaje = "FALTAN DATOS PARA MATRICULAR";
    }

} else if ($metodo == 'PUT') {
    // PUT: los parámetros se leen desde php://input
    parse_str(file_get_contents("php://input"), $parametros);

    if (isset($parametros['matricula']) && isset($parametros['curso'])) {
        $consulta = $conexion->prepare("SELECT matricula FROM alumno WHERE matricula = ?");
        $consulta->execute([$parametros['matricula']]);

        if ($consulta->fetch()) {
            $consulta = $conexion->prepare("UPDATE alumno SET curso = ? WHERE matricula = ?");
            $consulta->execute([$parametros['curso'], $parametros['matricula']]);
            $mensaje = "CURSO DEL ALUMNO MODIFICADO CORRECTAMENTE";
        } else {
            $codEstado = 404;
            $mensaje = "ALUMNO NO ENCONTRADO";
        }
    } else {
        $codEstado = 400;
        $mensaje = "FALTAN DATOS PARA CAMBIAR EL CURSO";
    }

} else if ($metodo == 'DELETE') {
    // DELETE: los parámetros se leen desde php://input
    parse_str(file_get_contents("php://input"), $parametros);

    if (isset($parametros['matricula'])) {
        $consulta = $conexion->prepare("SELECT matricula FROM alumno WHERE matricula = ?");
        $consulta->execute([$parametros['matricula']]);

        if ($consulta->fetch()) {
            $consulta = $conexion->prepare("DELETE FROM alumno WHERE matricula = ?");
            $consulta->execute([$parametros['matricula']]);
            // Las matrículas relacionadas se borran por ON DELETE CASCADE.
            $mensaje = "ALUMNO BORRADO CORRECTAMENTE";
        } else {
            $codEstado = 404;
            $mensaje = "ALUMNO NO ENCONTRADO";
        }
    } else {
        $codEstado = 400;
        $mensaje = "FALTA LA MATRÍCULA DEL ALUMNO";
    }
} else {
    $codEstado = 400;
    $mensaje = "MÉTODO HTTP NO PERMITIDO";
}

setCabecera($codEstado, $mensaje);
echo json_encode($devolver, JSON_UNESCAPED_UNICODE);

function setCabecera($codEstado, $mensaje) {
    header("HTTP/1.1 $codEstado $mensaje");
    header("Content-Type: application/json;charset=utf-8");
}
?>
