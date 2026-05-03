<?php
class Libro extends Publicacion {
    private $autor;

    public function __construct($id, $titulo, $precio, $autor) {
        parent::__construct($id, $titulo, $precio);
        $this->autor = $autor;
    }

    public function getDatoEspecifico() {
        return "Autor: " . $this->autor;
    }
}