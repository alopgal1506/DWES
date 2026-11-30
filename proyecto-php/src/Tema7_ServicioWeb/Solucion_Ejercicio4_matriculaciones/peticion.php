<?php
// URL del servicio web. Ajustada a la ruta del ejercicio.
$url = "http://localhost:8080/Tema7_ServicioWeb/Solucion_Ejercicio4_matriculaciones/consultas.php";

if (isset($_REQUEST['filtraCurso'])) {
    $parametros = "?curso=" . urlencode($_REQUEST['curso']);
    mostrarDatos($url, $parametros);
} else if (isset($_REQUEST['filtraNombre'])) {
    $parametros = "?nombre=" . urlencode($_REQUEST['nombre']);
    mostrarDatos($url, $parametros);
} else if (isset($_REQUEST['filtraAsignaturas'])) {
    $parametros = "?matricula=" . urlencode($_REQUEST['matricula']);
    mostrarDatos($url, $parametros);
} else if (isset($_REQUEST['matricular'])) {
    $datos = ["matricula" => $_REQUEST['matricula'], "codigo" => $_REQUEST['codigo']];
    pideServicio($url, $datos, "POST");
} else if (isset($_REQUEST['cambiarCurso'])) {
    $datos = ["matricula" => $_REQUEST['matricula'], "curso" => $_REQUEST['curso']];
    pideServicio($url, $datos, "PUT");
} else if (isset($_REQUEST['borrar'])) {
    $datos = ["matricula" => $_REQUEST['matricula']];
    pideServicio($url, $datos, "DELETE");
}

function mostrarEstado($codEstado, $mensaje) {
    echo "<p>STATUS: " . htmlspecialchars($codEstado) . "</p>";
    echo "<p>" . htmlspecialchars($mensaje) . "</p>";
}

function mostrarDatos($url, $parametros) {
    $data = @file_get_contents($url . $parametros);
    if ($data === false || !isset($http_response_header[0])) {
        mostrarEstado("ERROR", "No se ha podido conectar con el servicio.");
    } else {
        $respuesta = json_decode($data);
        $codEstado = substr($http_response_header[0], 9, 3);
        $mensaje = substr($http_response_header[0], 13);

        if ($codEstado == 200 && count($respuesta) > 0) {
            echo "<table>";
            echo "<tr>";
            foreach ($respuesta[0] as $campo => $valor) {
                echo "<th>" . htmlspecialchars($campo) . "</th>";
            }
            echo "</tr>";
            foreach ($respuesta as $fila) {
                echo "<tr>";
                foreach ($fila as $valor) {
                    echo "<td>" . htmlspecialchars((string)$valor) . "</td>";
                }
                echo "</tr>";
            }
            echo "</table>";
            mostrarEstado($codEstado, $mensaje);
        } else {
            mostrarEstado($codEstado, $mensaje);
        }
    }
    echo "<a href='index.php'>VOLVER A LA PÁGINA DE CONSULTAS</a>";
}

function pideServicio($url, $datos, $metodo) {
    $opciones = [
        "http" => [
            "header" => "Content-type: application/x-www-form-urlencoded\r\n",
            "method" => $metodo,
            "content" => http_build_query($datos)
        ],
    ];
    $contexto = stream_context_create($opciones);
    @file_get_contents($url, false, $contexto);

    if (isset($http_response_header[0])) {
        $codEstado = substr($http_response_header[0], 9, 3);
        $mensaje = substr($http_response_header[0], 13);
        mostrarEstado($codEstado, $mensaje);
    } else {
        mostrarEstado("ERROR", "No se ha podido conectar con el servicio.");
    }
    echo "<a href='index.php'>VOLVER A LA PÁGINA DE CONSULTAS</a>";
}
?>
