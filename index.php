<?php
$nombre = isset($_POST['nombre']) ? $_POST['nombre'] : '';
$correo = isset($_POST['correo']) ? $_POST['correo'] : '';

$seccion = isset($_GET['seccion']) ? $_GET['seccion'] : 'inicio';

include 'views/header.php';

switch ($seccion) {
    case 'unidades':
        include 'views/unidades.php';
        break;
    case 'contacto':
        include 'views/contacto.php';
        break;
    default:
        include 'views/inicio.php';
        break;
}

include 'views/footer.php';
