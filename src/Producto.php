<?php
/**
 * Clase Producto
 *
 * Representa un producto dentro del sistema.
 * 
 * @author Ariana
 * @version 1.0
 */
class Producto {
    /**
     * Nombre del producto.
     * @var string
     */
    private $nombre;

    /**
     * Precio del producto.
     * @var float
     */
    private $precio;

    /**
     * Constructor de la clase Producto.
     *
     * @param string $nombre Nombre del producto.
     * @param float $precio Precio del producto.
     */
    public function __construct($nombre, $precio) {
        $this->nombre = $nombre;
        $this->precio = $precio;
    }

    /**
     * Obtiene el nombre del producto.
     * @return string
     */
    public function getNombre() {
        return $this->nombre;
    }

    /**
     * Obtiene el precio del producto.
     * @return float
     */
    public function getPrecio() {
        return $this->precio;
    }
}
