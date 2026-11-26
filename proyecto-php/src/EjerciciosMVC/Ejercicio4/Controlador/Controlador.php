<?php

require_once __DIR__ . '/../Modelo/Alumno.php';

$error = '';
$porPagina = 5;
$pagina = (int)($_POST['pagina'] ?? $_GET['pagina'] ?? 1);
if ($pagina < 1) {
    $pagina = 1;
}
$total = Alumno::contarAlumnos();
$totalPaginas = max(1, (int)ceil($total / $porPagina));
if ($pagina > $totalPaginas) {
    $pagina = $totalPaginas;
}
$inicio = ($pagina - 1) * $porPagina;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (isset($_POST['eliminar'])) {
        $alumno = new Alumno($_POST['matricula'], '', '', '');
        $alumno->delete();
    }

    if (isset($_POST['insertar'])) {
        $matricula = trim($_POST['matricula'] ?? '');
        $nombre = trim($_POST['nombre'] ?? '');
        $apellidos = trim($_POST['apellidos'] ?? '');
        $curso = trim($_POST['curso'] ?? '');
        if ($matricula === '' || $nombre === ''| $apellidos === '' | $curso === '') {
            $error = 'Campos vacios';
        } else {
            $alumno = new Alumno($matricula, $nombre, $apellidos, $curso);
            $alumno->insert();
        }
    }

    if (isset($_POST['actualizar'])) {
        $matricula = trim($_POST['matricula'] ?? '');
        $nombre = trim($_POST['nombre'] ?? '');
        $apellidos = trim($_POST['apellidos'] ?? '');
        $curso = trim($_POST['curso'] ?? '');
        if ($nombre === '' || $apellidos === ''|| $curso==='') {
            $error = 'Campos vacios';
        } else {
            $alumno = new Alumno($matricula, $nombre, $apellidos, $curso);
            $alumno->update();
        }
    }

    if ($error === '') {
        header('Location: Controlador.php?pagina=' . $pagina);
        exit;
    }
}

$alumnos = Alumno::getAlumnoPaginados($inicio, $porPagina);

$editar = null;
if (isset($_GET['matricula'])) {
    $editar = Alumno::getAlumnoById($_GET['matricula']);
}

// El controlador es quien carga la vista
require_once __DIR__ . '/../Vista/Vista.php';
?>