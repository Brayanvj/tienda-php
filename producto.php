<?php
require_once 'interProducto.php';

abstract class Producto implements IProducto {
    protected $id;
    protected $nombre;
    protected $precio;

    public function __construct($id, $nombre, $precio) {
        $this->id = $id;
        $this->nombre = $nombre;
        $this->precio = $precio;
    }

    // Métodos accesores (opcionalmente útiles)
    public function getId() {
        return $this->id;
    }

    public function getNombre() {
        return $this->nombre;
    }

    public function getPrecio() {
        return $this->precio;
    }

    abstract public function mostrarDetalles();
}
