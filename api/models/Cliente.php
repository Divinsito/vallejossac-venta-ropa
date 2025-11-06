<?php
class Cliente {
    private $conn;
    private $table_name = "clientes";

    // Propiedades
    public $id_cliente;
    public $codigo_cliente;
    public $nombre;
    public $apellido;
    public $dni;
    public $email;
    public $telefono;
    public $direccion;
    public $fecha_registro;

    public function __construct($db){
        $this->conn = $db;
    }

    // Ver todo los clientes
    public function read() {
        $query = "SELECT * FROM clientes";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }

    // Ver cliente unico
    public function readOne() {
        $query = "CALL sp_mostrar_cliente_por_codigo(:cod_cli)";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":cod_cli", $this->codigo_cliente);
        $stmt->execute();
        return $stmt;
    }

    // Crear cliente
    public function create() {
        $query = "CALL sp_registrar_cliente(:cod_cli, :nombre, :apellido, :dni, :email, :telefono, :direccion)";
        $stmt = $this->conn->prepare($query);
        
        // Sanitizar
        $this->codigo_cliente = htmlspecialchars(strip_tags($this->codigo_cliente));
        $this->nombre = htmlspecialchars(strip_tags($this->nombre));
        $this->apellido = htmlspecialchars(strip_tags($this->apellido));
        $this->dni = htmlspecialchars(strip_tags($this->dni));
        $this->email = htmlspecialchars(strip_tags($this->email));
        $this->telefono = htmlspecialchars(strip_tags($this->telefono));
        $this->direccion = htmlspecialchars(strip_tags($this->direccion));
        
        // Bind
        $stmt->bindParam(":cod_cli", $this->codigo_cliente);
        $stmt->bindParam(":nombre", $this->nombre);
        $stmt->bindParam(":apellido", $this->apellido);
        $stmt->bindParam(":dni", $this->dni);
        $stmt->bindParam(":email", $this->email);
        $stmt->bindParam(":telefono", $this->telefono);
        $stmt->bindParam(":direccion", $this->direccion);

        return $stmt->execute();
    }

    // Actualizar cliente
    public function update() {
        $query = "CALL sp_actualizar_cliente(:cod_cli, :nombre, :apellido, :dni, :email, :telefono, :direccion)";
        $stmt = $this->conn->prepare($query);
        
        // Bind
        $stmt->bindParam(":cod_cli", $this->codigo_cliente);
        $stmt->bindParam(":nombre", $this->nombre);
        $stmt->bindParam(":apellido", $this->apellido);
        $stmt->bindParam(":dni", $this->dni);
        $stmt->bindParam(":email", $this->email);
        $stmt->bindParam(":telefono", $this->telefono);
        $stmt->bindParam(":direccion", $this->direccion);

        return $stmt->execute();
    }

    // Eliminar cliente
    public function delete() {
        $query = "CALL sp_borrar_cliente(:cod_cli)";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":cod_cli", $this->codigo_cliente);
        return $stmt->execute();
    }
}