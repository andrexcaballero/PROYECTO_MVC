<?php
require_once 'models/Usuario.php';

class UsuarioController {
    private $usuario;

    public function __construct() {
        $this->usuario = new Usuario();
    }

    public function crear() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->usuario->crear($_POST['nombre'], $_POST['email']);
            header("Location: index.php?action=read");
        }
        require 'views/create.php';
    }

    public function leer() {
        $usuarios = $this->usuario->leer();
        require 'views/read.php';
    }

    public function actualizar($id) {
        $usuario = $this->usuario->encontrar($id);
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->usuario->actualizar($id, $_POST['nombre'], $_POST['email']);
            header("Location: index.php?action=read");
        }
        require 'views/update.php';
    }

    public function eliminar($id) {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->usuario->eliminar($id);
            header("Location: index.php?action=read");
        }
        $usuario = $this->usuario->encontrar($id);
        require 'views/delete.php';
    }
}
?>
