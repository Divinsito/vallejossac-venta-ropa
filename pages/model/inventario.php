<?php
class Inventario {
    private $codigo_inventario;
    private $id_producto;
    private $id_talla;
    private $cantidad;


    public function __construct($codigo_inventario, $id_producto, $id_talla, $cantidad) {
        $this->codigo_inventario = $codigo_inventario;
        $this->id_producto = $id_producto;
        $this->id_talla = $id_talla;
        $this->cantidad = $cantidad;
    }


    public function getCodigoInventario() {
        return $this->codigo_inventario;
    }

    public function getIdProducto() {
        return $this->id_producto;
    }

    public function getIdTalla() {
        return $this->id_talla;
    }

    public function getCantidad() {
        return $this->cantidad;
    }


    public function setCodigoInventario($codigo_inventario) {
        $this->codigo_inventario = $codigo_inventario;
    }

    public function setIdProducto($id_producto) {
        $this->id_producto = $id_producto;
    }

    public function setIdTalla($id_talla) {
        $this->id_talla = $id_talla;
    }

    public function setCantidad($cantidad) {
        $this->cantidad = $cantidad;
    }
}

?>
