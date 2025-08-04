<?php
require_once 'producto.php';

class Electronico extends Producto {
    private $marca;
    private $modelo;

    public function __construct($id, $nombre, $precio, $marca, $modelo) {
        parent::__construct($id, $nombre, $precio);
        $this->marca = $marca;
        $this->modelo = $modelo;
    }

    public function mostrarDetalles() {
        echo "<p><strong>Electrónico:</strong> {$this->nombre} | Marca: {$this->marca} | Modelo: {$this->modelo} | Precio: $ {$this->precio}</p>";
    }
}
