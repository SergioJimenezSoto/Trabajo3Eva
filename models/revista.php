<?php
class Revista extends Publicacion {
    private $edicion;

    public function __construct($id, $titulo, $precio, $edicion) {
        parent::__construct($id, $titulo, $precio);
        $this->edicion = $edicion;
    }

    public function getDatoEspecifico() {
        return "Edición: " . $this->edicion;
    }
}