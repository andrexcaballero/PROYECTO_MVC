<?php
require 'controllers/UsuarioController.php';

$controller = new UsuarioController();

$action = $_GET['action'] ?? 'read';
$id = $_GET['id'] ?? null;

switch ($action) {
    case 'create':
        $controller->crear();
        break;
    case 'read':
        $controller->leer();
        break;
    case 'update':
        $controller->actualizar($id);
        break;
    case 'delete':
        $controller->eliminar($id);
        break;
    default:
        $controller->leer();
        break;
}
?>
