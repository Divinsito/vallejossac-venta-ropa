<?php
class Producto {
    private $codigo_producto;
    private $nombre_producto;
    private $descripcion;
    private $referencia;
    private $precio_costo;
    private $precio_venta;
    private $id_categoria;
    private $id_proveedor;
    
     public function __construct($codigo_producto, $nombre_producto, $descripcion, $referencia, $precio_costo, $precio_venta, $id_categoria, $id_proveedor) {
        $this->codigo_producto = $codigo_producto;
        $this->nombre_producto = $nombre_producto;
        $this->descripcion = $descripcion;
        $this->referencia = $referencia;
        $this->precio_costo = $precio_costo;
        $this->precio_venta = $precio_venta;
        $this->id_categoria = $id_categoria;
        $this->id_proveedor = $id_proveedor;
    }

    
    public function getCodigoProducto() {
        return $this->codigo_producto;
    }

    public function getNombreProducto() {
        return $this->nombre_producto;
    }

    public function getDescripcion() {
        return $this->descripcion;
    }

    public function getReferencia() {
        return $this->referencia;
    }

    public function getPrecioCosto() {
        return $this->precio_costo;
    }

    public function getPrecioVenta() {
        return $this->precio_venta;
    }

    public function getIdCategoria() {
        return $this->id_categoria;
    }

    public function getIdProveedor() {
        return $this->id_proveedor;
    }

    // Setters
    public function setCodigoProducto($codigo_producto) {
        $this->codigo_producto = $codigo_producto;
    }

    public function setNombreProducto($nombre_producto) {
        $this->nombre_producto = $nombre_producto;
    }

    public function setDescripcion($descripcion) {
        $this->descripcion = $descripcion;
    }

    public function setReferencia($referencia) {
        $this->referencia = $referencia;
    }

    public function setPrecioCosto($precio_costo) {
        $this->precio_costo = $precio_costo;
    }

    public function setPrecioVenta($precio_venta) {
        $this->precio_venta = $precio_venta;
    }

    public function setIdCategoria($id_categoria) {
        $this->id_categoria = $id_categoria;
    }

    public function setIdProveedor($id_proveedor) {
        $this->id_proveedor = $id_proveedor;
    }

}
?>
