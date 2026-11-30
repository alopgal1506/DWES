<?php
require_once __DIR__ . '/../Modelo/Libro.php';

$error = '';
$porPagina = 5;
$pagina = (int)($_POST['pagina'] ?? $_GET['pagina'] ?? 1);
if ($pagina < 1) {
    $pagina = 1;
}
$total = Libro::contarLibro();
$totalPaginas = max(1, (int)ceil($total / $porPagina));
if ($pagina > $totalPaginas) {
    $pagina = $totalPaginas;
}
$inicio = ($pagina - 1) * $porPagina;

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
        header('Location: controlador.php?pagina=' . $pagina);
        exit;
    }
}

$libros = Libro::getLibroPaginados($inicio, $porPagina);

$editar = null;
if (isset($_GET['id'])) {
    $editar = Libro::getLibroById($_GET['id']);
}

require_once __DIR__ . '/../Vista/vista.php';

?>