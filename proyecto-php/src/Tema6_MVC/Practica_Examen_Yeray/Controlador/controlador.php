<?php
require_once __DIR__ . '/../Modelo/Libro.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (isset($_POST['eliminar'])) {
        $libro = new libro( '', '', '', $_POST['id'], '');
        $libro->delete();
    }

    if (isset($_POST['insertar'])) {
        $titulo = trim($_POST['titulo'] ?? '');
        $autor = trim($_POST['autor'] ?? '');
        $editorial = trim($_POST['editorial'] ?? '');
        if ($titulo === ''| $autor === '' | $editorial === '') {
            $error = 'Campos vacios';
        } else {
            $libro = new libro($titulo, $autor, $editorial);
            $libro->insert();
        }
    }

    if (isset($_POST['actualizar'])) {
        $titulo = trim($_POST['titulo'] ?? '');
        $autor = trim($_POST['autor'] ?? '');
        $editorial = trim($_POST['editorial'] ?? '');
        if ($titulo === '' || $autor === ''|| $editorial==='') {
            $error = 'Campos vacios';
        } else {
            $libro = new libro($titulo, $autor, $editorial, (int)$_POST['id'], $_POST['anio']);
            $libro->update();
        }
    }
    if ($error === '') {
        header('Location: controlador.php');
        exit;
    }
}

$libros = Libro::getLibro();

$editar = null;
if (isset($_GET['id'])) {
    $editar = Libro::getLibroById($_GET['id']);
}

require_once __DIR__ . '/../Vista/vista.php';

?>