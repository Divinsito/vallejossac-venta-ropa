<?php
class Pedido {
    private $conn;
    private $table_name = "pedidos";

    // Propiedades
    public $id_pedido;
    public $codigo_pedido;
    public $codigo_cliente;
    public $fecha_pedido;
    public $estado;
    public $metodo_pago;
    public $total;

    public function __construct($db){
        $this->conn = $db;
    }

    // Leer todos los pedidos
    public function read() {
        $query = "CALL sp_listar_pedidos()";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }

    // Leer un pedido
    public function readOne() {
        $query = "CALL sp_mostrar_pedido_por_codigo(:cod_ped)";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":cod_ped", $this->codigo_pedido);
        $stmt->execute();
        return $stmt;
    }

    // Crear pedido
    public function create() {
        $query = "CALL sp_registrar_pedido(:cod_ped, :cod_cli, :fecha, :estado, :metodo, :total)";
        $stmt = $this->conn->prepare($query);
        
        // Sanitizar
        $this->codigo_pedido = htmlspecialchars(strip_tags($this->codigo_pedido));
        $this->codigo_cliente = htmlspecialchars(strip_tags($this->codigo_cliente));
        
        // Bind
        $stmt->bindParam(":cod_ped", $this->codigo_pedido);
        $stmt->bindParam(":cod_cli", $this->codigo_cliente);
        $stmt->bindParam(":fecha", $this->fecha_pedido);
        $stmt->bindParam(":estado", $this->estado);
        $stmt->bindParam(":metodo", $this->metodo_pago);
        $stmt->bindParam(":total", $this->total);

        return $stmt->execute();
    }

    // Actualizar pedido
    public function update() {
        $query = "CALL sp_actualizar_pedido(:cod_ped, :cod_cli, :fecha, :estado, :metodo, :total)";
        $stmt = $this->conn->prepare($query);
        
        // Bind
        $stmt->bindParam(":cod_ped", $this->codigo_pedido);
        $stmt->bindParam(":cod_cli", $this->codigo_cliente);
        $stmt->bindParam(":fecha", $this->fecha_pedido);
        $stmt->bindParam(":estado", $this->estado);
        $stmt->bindParam(":metodo", $this->metodo_pago);
        $stmt->bindParam(":total", $this->total);

        return $stmt->execute();
    }

    // Eliminar pedido
    public function delete() {
        $query = "CALL sp_borrar_pedido(:cod_ped)";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":cod_ped", $this->codigo_pedido);
        return $stmt->execute();
    }
}