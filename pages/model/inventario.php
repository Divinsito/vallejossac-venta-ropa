<?php
class Inventario {
    private $codigo_inventario;
    private $producto;         
    private $talla;           
    private $cantidad;

    public function __construct($codigo_inventario, $producto, $talla, $cantidad) {
        $this->codigo_inventario = $codigo_inventario;
        $this->producto = $producto;
        $this->talla = $talla;
        $this->cantidad = $cantidad;
    }

    public function getCodigoInventario() {
        return $this->codigo_inventario;
    }

    public function getProducto() {        
        return $this->producto;
    }

    public function getTalla() {          
        return $this->talla;
    }

    public function getCantidad() {
        return $this->cantidad;
    }

    public function setCodigoInventario($codigo_inventario) {
        $this->codigo_inventario = $codigo_inventario;
    }

    public function setProducto($producto) {    
        $this->producto = $producto;
    }

    public function setTalla($talla) {         
        $this->talla = $talla;
    }

    public function setCantidad($cantidad) {
        $this->cantidad = $cantidad;
    }
}
?>
