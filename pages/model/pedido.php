<?php
class Pedido
{
    private $codigo_pedido;
    private $codigo_cliente;
    private $fecha_pedido;
    private $estado;
    private $metodo_pago;
    private $total;
    private $fecha_registro;

    public function __construct(
        $codigo_pedido = null,
        $codigo_cliente = null,
        $fecha_pedido = null,
        $estado = null,
        $metodo_pago = null,
        $total = null,
        $fecha_registro = null
    ) {
        $this->codigo_pedido = $codigo_pedido;
        $this->codigo_cliente = $codigo_cliente;
        $this->fecha_pedido = $fecha_pedido;
        $this->estado = $estado;
        $this->metodo_pago = $metodo_pago;
        $this->total = $total;
        $this->fecha_registro = $fecha_registro;
    }

    // Getters
    public function getCodigoPedido()
    {
        return $this->codigo_pedido;
    }
    public function getCodigoCliente()
    {
        return $this->codigo_cliente;
    }
    public function getFechaPedido()
    {
        return $this->fecha_pedido;
    }
    public function getEstado()
    {
        return $this->estado;
    }
    public function getMetodoPago()
    {
        return $this->metodo_pago;
    }
    public function getTotal()
    {
        return $this->total;
    }
    public function getFechaRegistro()
    {
        return $this->fecha_registro;
    }

    // Setters
    public function setCodigoPedido($codigo_pedido)
    {
        $this->codigo_pedido = $codigo_pedido;
    }
    public function setCodigoCliente($codigo_cliente)
    {
        $this->codigo_cliente = $codigo_cliente;
    }
    public function setFechaPedido($fecha_pedido)
    {
        $this->fecha_pedido = $fecha_pedido;
    }
    public function setEstado($estado)
    {
        $this->estado = $estado;
    }
    public function setMetodoPago($metodo_pago)
    {
        $this->metodo_pago = $metodo_pago;
    }
    public function setTotal($total)
    {
        $this->total = $total;
    }
    public function setFechaRegistro($fecha_registro)
    {
        $this->fecha_registro = $fecha_registro;
    }
}
