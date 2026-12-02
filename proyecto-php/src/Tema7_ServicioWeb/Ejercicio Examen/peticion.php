<?php
// CLIENTE: recoge los formularios ($_REQUEST) y llama al servicio con file_get_contents
$url = "http://localhost/Tema7_ServicioWeb/Ejercicio%20Examen/servicio.php";

if (isset($_REQUEST['consultar'])) {
    // GET: los filtros van por la URL
    $parametros = "?nombre=" . urlencode($_REQUEST['nombre']) .
                  "&modulo=" . urlencode($_REQUEST['modulo']) .
                  "&grupo="  . urlencode($_REQUEST['grupo']) .
                  "&min="    . urlencode($_REQUEST['min']);
    mostrarDatos($url, $parametros);

} else if (isset($_REQUEST['insertar'])) {
    $datos = ["nombre" => $_REQUEST['nombre'], "nota" => $_REQUEST['nota'],
              "modulo" => $_REQUEST['modulo'], "grupo" => $_REQUEST['grupo']];
    pideServicio($url, $datos, "POST");

} else if (isset($_REQUEST['modificar'])) {
    $datos = ["nombre" => $_REQUEST['nombre'], "nota" => $_REQUEST['nota']];
    pideServicio($url, $datos, "PUT");

} else if (isset($_REQUEST['borrar'])) {
    $datos = ["nombre" => $_REQUEST['nombre']];
    pideServicio($url, $datos, "DELETE");
}

function mostrarEstado($codEstado, $mensaje) {
    echo "STATUS: " . $codEstado;
    echo "<br>" . $mensaje;
    echo "<br><a href='index.php'>VOLVER</a>";
}

function mostrarDatos($url, $parametros) {
    $data = @file_get_contents($url . $parametros);
    $codEstado = substr($http_response_header[0], 9, 3);
    $mensaje = substr($http_response_header[0], 13);

    if ($codEstado == 200) {
        $respuesta = json_decode($data); // objeto: clave -> atributo
        echo "<table border='1'><tr><th>Nombre</th><th>Nota</th><th>Módulo</th><th>Grupo</th></tr>";
        foreach ($respuesta as $alumno) {
            echo "<tr><td>$alumno->nombre</td><td>$alumno->nota</td>";
            echo "<td>$alumno->modulo</td><td>$alumno->grupo</td></tr>";
        }
        echo "</table>";
        echo "<a href='index.php'>VOLVER</a>";
    } else {
        mostrarEstado($codEstado, $mensaje);
    }
}

function pideServicio($url, $datos, $metodo) {
    $opciones = [
        "http" => [
            "header"  => "Content-Type: application/x-www-form-urlencoded\r\n",
            "method"  => $metodo,
            "content" => http_build_query($datos),
            "ignore_errors" => true
        ],
    ];

    $contexto = stream_context_create($opciones);

    $respuesta = file_get_contents($url, false, $contexto);

    $codEstado = substr($http_response_header[0], 9, 3);
    $mensaje = substr($http_response_header[0], 13);

    mostrarEstado($codEstado, $mensaje);
}