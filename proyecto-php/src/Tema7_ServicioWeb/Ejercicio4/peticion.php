<?php

$url = "http://localhost:8080/Tema7_ServicioWeb/Ejercicio4/consultas.php";

if (isset($_REQUEST['filtraCurso'])) {

    $parametros = "?curso=" . $_REQUEST['curso'];
    mostrarDatos($url, $parametros);

} else if (isset($_REQUEST['filtraNombre'])) {

    $parametros = "?nombre=" . urlencode($_REQUEST['nombre']);
    mostrarDatos($url, $parametros);

} else if (isset($_REQUEST['filtraAsignaturas'])) {

    $parametros = "?matricula=" . $_REQUEST['matricula'];
    mostrarDatos($url, $parametros);

} else if (isset($_REQUEST['matricular'])) {

    $datos = [
        "matricula" => $_REQUEST['matricula'],
        "codigo" => $_REQUEST['codigo']
    ];

    pideServicio($url, $datos, "POST");

} else if (isset($_REQUEST['cambiarCurso'])) {

    $datos = [
        "matricula" => $_REQUEST['matricula'],
        "curso" => $_REQUEST['curso']
    ];

    pideServicio($url, $datos, "PUT");

} else if (isset($_REQUEST['borrar'])) {

    $datos = [
        "matricula" => $_REQUEST['matricula']
    ];

    pideServicio($url, $datos, "DELETE");

}


// Mostrar estado
function mostrarEstado($codEstado, $mensaje) {

    echo "STATUS: " . $codEstado;
    echo "<br>" . $mensaje;

}


// Mostrar datos de las consultas GET
function mostrarDatos($url, $parametros) {

    $data = @file_get_contents($url . $parametros);

    $respuesta = json_decode($data);

    $codEstado = substr($http_response_header[0], 9, 3);
    $mensaje = substr($http_response_header[0], 13);

    if ($codEstado == 200) {

        if (count($respuesta) > 0) {

            echo "<table border='1'>";

            echo "<tr>";

            foreach ($respuesta[0] as $campo => $valor) {
                echo "<th>" . $campo . "</th>";
            }

            echo "</tr>";

            foreach ($respuesta as $fila) {

                echo "<tr>";

                foreach ($fila as $valor) {
                    echo "<td>" . $valor . "</td>";
                }

                echo "</tr>";

            }

            echo "</table>";

        } else {

            mostrarEstado($codEstado, $mensaje);

        }

    } else {

        mostrarEstado($codEstado, $mensaje);

    }

    echo "<a href='index.php'><h3>VOLVER A LA PÁGINA DE CONSULTAS</h3></a>";

}


// Realizar peticiones POST, PUT y DELETE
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

    $codEstado = substr($http_response_header[0], 9, 3);
    $mensaje = substr($http_response_header[0], 13);

    mostrarEstado($codEstado, $mensaje);

    echo "<a href='index.php'><h3>VOLVER A LA PÁGINA DE CONSULTAS</h3></a>";

}
?>