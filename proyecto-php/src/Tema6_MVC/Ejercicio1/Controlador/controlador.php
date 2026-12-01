<?php
require_once __DIR__ . '/../Modelo/Articulo.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (isset($_POST['eliminar'])) {
        $articulo = new Articulo('', '', (int)$_POST['identificador']);
        $articulo->delete();
    }

    if (isset($_POST['insertar'])) {
        $titulo = trim($_POST['titulo'] ?? '');
        $contenido = trim($_POST['contenido'] ?? '');
        if ($titulo === '' || $contenido === '') {
            $error = 'El título y el contenido son obligatorios';
        } else {
            $articulo = new Articulo($titulo, $contenido);
            $articulo->insert();
        }
    }

    if (isset($_POST['actualizar'])) {
        $titulo = trim($_POST['titulo'] ?? '');
        $contenido = trim($_POST['contenido'] ?? '');
        if ($titulo === '' || $contenido === '') {
            $error = 'El título y el contenido son obligatorios';
        } else {
            $articulo = new Articulo($titulo, $contenido, (int)$_POST['identificador'], $_POST['fechaPublicacion']);
            $articulo->update();
        }
    }

    if ($error === '') {
        header('Location: controlador.php');
        exit;
    }
}

// Asegúrate de que este método exista en tu modelo Articulo.php (ej. getArticulos() o getAll())
$articulos = Articulo::getArticulos();

$editar = null;
if (isset($_GET['identificador'])) {
    $editar = Articulo::getArticuloById($_GET['identificador']);
}

// El controlador es quien carga la vista
require_once __DIR__ . '/../Vista/vista.php';