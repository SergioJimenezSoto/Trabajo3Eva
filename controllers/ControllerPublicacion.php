<?php
class ControllerPublicacion {
    private $gestor;

    public function __construct() {
        $this->gestor = new GestorPDO();
    }

    public function listar() {
        $publicaciones = $this->gestor->obtenerPublicaciones();
        require 'views/listar.php';
    }

    public function crear() {
        if (!isset($_SESSION['usuario'])) header('Location: index.php');
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->gestor->crearPublicacion($_POST['tipo'], $_POST['titulo'], $_POST['precio'], $_POST['dato_extra']);
            header('Location: index.php?controller=Publicacion&action=listar');
        } else {
            require 'views/crear.php';
        }
    }

    public function editar($id) {
        if (!isset($_SESSION['usuario'])) header('Location: index.php');
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->gestor->editarPublicacion($id, $_POST['titulo'], $_POST['precio'], $_POST['dato_extra']);
            header('Location: index.php?controller=Publicacion&action=listar');
        } else {
            $publicacion = $this->gestor->obtenerPublicacion($id);
            require 'views/editar.php';
        }
    }

    public function eliminar($id) {
        if (!isset($_SESSION['usuario'])) header('Location: index.php');
        $this->gestor->eliminarPublicacion($id);
        header('Location: index.php?controller=Publicacion&action=listar');
    }
}