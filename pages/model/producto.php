<?php
class Producto
{
    private $codigo_producto;
    private $nombre_producto;
    private $descripcion;
    private $referencia;
    private $precio_costo;
    private $precio_venta;
    private $id_categoria;
    private $id_proveedor;

    public function __construct($codigo_cliente, $nombre_producto, $descripcion, $referencia, $precio_costo, $precio_venta, $id_categoria, $id_proveedor)
    {
        $this->codigo_producto = $codigo_cliente;
        $this->nombre_producto = $nombre_producto;
        $this->descripcion = $descripcion;
        $this->referencia = $referencia;
        $this->precio_costo = $precio_costo;
        $this->precio_venta = $precio_venta;
        $this->id_categoria = $id_categoria;
        $this->id_proveedor = $id_proveedor;
    }

    public function getCodigo_producto()
    {
        return $this->codigo_producto;
    }

    public function getNombre_producto()
    {
        return $this->nombre_producto;
    }

    public function getDescripcion()
    {
        return $this->descripcion;
    }

    public function getReferencia()
    {
        return $this->referencia;
    }

    public function getPrecio_costo()
    {
        return $this->precio_costo;
    }

    public function getPrecio_venta()
    {
        return $this->precio_venta;
    }

    public function getId_categoria()
    {
        return $this->id_categoria;
    }

    public function getId_proveedor()
    {
        return $this->id_proveedor;
    }

    public function setCodigo_producto($codigo_producto)
    {
        $this->codigo_producto = $codigo_producto;
    }

    public function setNombre_producto($nombre_producto)
    {
        $this->nombre_producto = $nombre_producto;
    }

    public function setDescripcion($descripcion)
    {
        $this->descripcion = $descripcion;
    }

    public function setReferencia($referencia)
    {
        $this->referencia = $referencia;
    }

    public function setPrecio_costo($precio_costo)
    {
        $this->precio_costo = $precio_costo;
    }

    public function setPrecio_venta($precio_venta)
    {
        $this->precio_venta = $precio_venta;
    }

    public function setId_categoria($id_categoria)
    {
        $this->id_categoria = $id_categoria;
    }

    public function setId_proveedor($id_proveedor)
    {
        $this->id_proveedor = $id_proveedor;
    }
}
