<?php
require_once 'Producto.php';

class Ropa extends Producto {
    private $talla;
    private $genero;

    public function __construct($id, $nombre, $precio, $talla, $genero) {
        parent::__construct($id, $nombre, $precio);
        $this->talla = $talla;
        $this->genero = $genero;
    }

    public function mostrarDetalles() {
        echo "<p><strong>Ropa:</strong> {$this->nombre} | Talla: {$this->talla} | Género: {$this->genero} | Precio: $ {$this->precio}</p>";
    }
}
