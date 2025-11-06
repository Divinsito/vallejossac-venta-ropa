<?php
class Cliente {
    private $codigo_cliente;
    private $nombre;
    private $apellido;
    private $dni;
    private $email;
    private $telefono;
    private $direccion;
    private $fecha_registro;

    public function __construct($codigo_cliente = null, $nombre = null, $apellido = null, $dni = null, $email = null, $telefono = null, $direccion = null, $fecha_registro = null) {
        $this->codigo_cliente = $codigo_cliente;
        $this->nombre = $nombre;
        $this->apellido = $apellido;
        $this->dni = $dni;
        $this->email = $email;
        $this->telefono = $telefono;
        $this->direccion = $direccion;
        $this->fecha_registro = $fecha_registro;
    }

    // Getters
    public function getCodigoCliente() { return $this->codigo_cliente; }
    public function getNombre() { return $this->nombre; }
    public function getApellido() { return $this->apellido; }
    public function getDni() { return $this->dni; }
    public function getEmail() { return $this->email; }
    public function getTelefono() { return $this->telefono; }
    public function getDireccion() { return $this->direccion; }
    public function getFechaRegistro() { return $this->fecha_registro; }

    // Setters
    public function setCodigoCliente($codigo_cliente) { $this->codigo_cliente = $codigo_cliente; }
    public function setNombre($nombre) { $this->nombre = $nombre; }
    public function setApellido($apellido) { $this->apellido = $apellido; }
    public function setDni($dni) { $this->dni = $dni; }
    public function setEmail($email) { $this->email = $email; }
    public function setTelefono($telefono) { $this->telefono = $telefono; }
    public function setDireccion($direccion) { $this->direccion = $direccion; }
    public function setFechaRegistro($fecha_registro) { $this->fecha_registro = $fecha_registro; }
}
?>