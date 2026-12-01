<?php

/*Variables de respuestas */
$codEstado = 200;
$mensaje = 'OK';
$datos = null;

/*Creamos la conexión a la base de datos */
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
try {
    $conexion = new mysqli("mysql_db", "root", "root", "escuela");
    $conexion->set_charset("utf8");

} catch (mysqli_sql_exception $e) {
    header('HTTP/1.1 500 ERROR INTERNO DEL SERVIDOR');
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode(['codigo' => 500, 'mensaje' => 'ERROR INTERNO DEL SERVIDOR', 'datos' => null]);
    exit;
}


/*Matriculación de un alumno en una asignatura.*/
if ($_SERVER['REQUEST_METHOD'] === 'PUT') {

    /* Para PUT obtenemos los parámetros del cuerpo */
    parse_str(file_get_contents("php://input"), $parametros);

    /* MATRICULAR a un alumno en una asignatura */
    if (!isset($parametros['alumno']) || !isset($parametros['asignatura'])) {
        $codEstado = 400;
        $mensaje = 'FALTAN PARAMETROS: alumno y asignatura';

    } else {

        /* Comprobamos que el alumno existe */
        $stmt = $conexion->prepare("SELECT * FROM alumno WHERE matricula = ?");
        $stmt->bind_param("s", $parametros['alumno']);
        $stmt->execute();

        $existeAlumno = $stmt->get_result()->num_rows > 0;
        $stmt->close();

        /* Comprobamos que la asignatura existe */
        $stmt = $conexion->prepare("SELECT * FROM asignatura WHERE codigo = ?");
        $stmt->bind_param("i", $parametros['asignatura']);
        $stmt->execute();

        $existeAsignatura = $stmt->get_result()->num_rows > 0;
        $stmt->close();

        if (!$existeAlumno) {
            $codEstado = 404;
            $mensaje = 'ALUMNO NO ENCONTRADO';

        } elseif (!$existeAsignatura) {
            $codEstado = 404;
            $mensaje = 'ASIGNATURA NO ENCONTRADA';

        } else {

            /* Comprobamos que no está ya matriculado */
            $stmt = $conexion->prepare("SELECT * FROM matricula_asignatura WHERE matricula = ? AND codigo = ?");
            $stmt->bind_param("si", $parametros['alumno'], $parametros['asignatura']);
            $stmt->execute();

            $yaMatriculado = $stmt->get_result()->num_rows > 0;
            $stmt->close();

            if ($yaMatriculado) {
                $codEstado = 409;
                $mensaje = 'EL ALUMNO YA ESTA MATRICULADO EN LA ASIGNATURA';

            } else {

                /* Insertamos la matrícula */
                $stmt = $conexion->prepare("INSERT INTO matricula_asignatura (matricula, codigo) VALUES (?, ?)");
                $stmt->bind_param("si", $parametros['alumno'], $parametros['asignatura']);
                $stmt->execute();
                $stmt->close();

                $codEstado = 201;
                $mensaje = 'ALUMNO MATRICULADO CORRECTAMENTE';
            }
        }
    }
/*Borrar un alumno */
}elseif($_SERVER['REQUEST_METHOD'] === 'DELETE'){
    /*Obtener los paramtros del cuerpo */
    parse_str(file_get_contents("php://input"), $parametros);
    
    if (!isset($parametros['alumno']) || trim($parametros['alumno']) === '') {
        $codEstado = 400;
        $mensaje = 'FALTA EL PARAMETRO alumno';
    }else{
         /* Comprobamos que el alumno existe */
        $stmt = $conexion->prepare("SELECT * FROM alumno WHERE matricula = ?");
        $stmt->bind_param("s", $parametros['alumno']);
        $stmt->execute();

        $existeAlumno = $stmt->get_result()->num_rows > 0;
        $stmt->close();

        if (!$existeAlumno) {
            $codEstado = 404;
            $mensaje = 'ALUMNO NO ENCONTRADO';

        } else {
            /* Borramos el alumno */
            $stmt = $conexion->prepare("DELETE FROM alumno WHERE matricula = ?");
            $stmt->bind_param("s", $parametros['alumno']);
            $stmt->execute();
            $stmt->close();

            $codEstado = 200;
            $mensaje = 'ALUMNO BORRADO CORRECTAMENTE';
        }
    }

/*Mostrar la información */
} elseif ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    $codEstado = 405;
    $mensaje = 'METODO NO PERMITIDO';
/*Que no se han pasado tres parámetros */
} elseif (isset($_GET['grupo']) && isset($_GET['cadena']) && isset($_GET['alumno'])) {
    $codEstado = 400;
    $mensaje = 'INDICA SOLO UN PARAMETRO: grupo, cadena o alumno';

/*Los alumnos de un grupo pasado por parámetro */
} elseif (isset($_GET['grupo'])) {
    $sql = "SELECT * FROM alumno WHERE curso=?";
    $stmt = $conexion->prepare($sql);
    $stmt->bind_param("s", $_GET['grupo']);
    $stmt->execute();

    $resultado = $stmt->get_result();
    $alumnos = $resultado->fetch_all(MYSQLI_ASSOC);
    $stmt->close();

    if (count($alumnos) === 0) {
        $codEstado = 404;
        $mensaje = 'GRUPO SIN ALUMNOS O NO EXISTENTE';
    } else {
        $datos = $alumnos;
    }
/*Alumnos cuyo nombre contenga la cadena pasada por parámetro */
} elseif (isset($_GET['cadena'])) {
    $sql = "SELECT * FROM alumno WHERE nombre LIKE ?";
    $stmt = $conexion->prepare($sql);
    $cadena = '%' . $_GET['cadena'] . '%';
    $stmt->bind_param("s", $cadena);
    $stmt->execute();

    $resultado = $stmt->get_result();
    $alumnos = $resultado->fetch_all(MYSQLI_ASSOC);
    $stmt->close();

    if (count($alumnos) === 0) {
        $codEstado = 404;
        $mensaje = 'NO HAY ALUMNOS CON ESE NOMBRE';
    } else {
        $datos = $alumnos;
    }

/*Asignaturas de un alumno pasado por parámetro. */
} elseif (isset($_GET['alumno'])) {
    $sql = "SELECT asig.codigo, asig.nombre
            FROM matricula_asignatura a
            JOIN asignatura asig ON a.codigo = asig.codigo
            WHERE a.matricula = ?";
    $stmt = $conexion->prepare($sql);
      $stmt->bind_param("s", $_GET['alumno']);
    $stmt->execute();

    $resultado = $stmt->get_result();
    $asignaturas = $resultado->fetch_all(MYSQLI_ASSOC);
    $stmt->close();

    if (count($asignaturas) === 0) {
        $codEstado = 404;
        $mensaje = 'ALUMNO SIN ASIGNATURAS MATRICULADAS';
    } else {
        $datos = $asignaturas;
    }
}else {
    $codEstado = 400;
    $mensaje = 'FALTA PARAMETROS';
}
/*Enviamos los datos */
header("HTTP/1.1 $codEstado $mensaje");
header('Content-Type: application/json; charset=utf-8');
echo json_encode(
    ['codigo' => $codEstado, 'mensaje' => $mensaje, 'datos' => $datos],
    JSON_UNESCAPED_UNICODE
);