<?php
require_once 'Producto.php';

class Alimento extends Producto {
    private $caducidad;
    private $tipo;

    public function __construct($id, $nombre, $precio, $caducidad, $tipo) {
        parent::__construct($id, $nombre, $precio);
        $this->caducidad = $caducidad;
        $this->tipo = $tipo;
    }

    public function mostrarDetalles() {
        echo "<p><strong>Alimento:</strong> {$this->nombre} | Tipo: {$this->tipo} | Caducidad: {$this->caducidad} | Precio: $ {$this->precio}</p>";
    }
}
