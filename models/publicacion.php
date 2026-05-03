<?php
abstract class Publicacion {
    protected $id;
    protected $titulo;
    protected $precio;

    public function __construct($id, $titulo, $precio) {
        $this->id = $id;
        $this->titulo = $titulo;
        $this->precio = $precio;
    }

    // Este es el método que faltaba y causaba el error
    public function getId() {
        return $this->id;
    }

    public function getTitulo() {
        return $this->titulo;
    }

    public function getPrecio() {
        return $this->precio;
    }

    // Obliga a los hijos a dar su información específica
    abstract public function getDatoEspecifico();
}