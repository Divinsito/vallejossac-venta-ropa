<?php
class Proveedor {
    private $codigo_proveedor;
    private $nombre_proveedor;
    private $contacto;
    private $telefono;
    private $email;
    private $direccion;

    public function __construct($codigo_proveedor, $nombre_proveedor, $contacto, $telefono, $email, $direccion) {
        $this->codigo_proveedor = $codigo_proveedor;
        $this->nombre_proveedor = $nombre_proveedor;
        $this->contacto = $contacto;
        $this->telefono = $telefono;
        $this->email = $email;
        $this->direccion = $direccion;
    }

    public function getCodigoProveedor() {
        return $this->codigo_proveedor;
    }

    public function getNombreProveedor() {
        return $this->nombre_proveedor;
    }

    public function getContacto() {
        return $this->contacto;
    }

    public function getTelefono() {
        return $this->telefono;
    }

    public function getEmail() {
        return $this->email;
    }

    public function getDireccion() {
        return $this->direccion;
    }

    // Setters
    public function setCodigoProveedor($codigo_proveedor) {
        $this->codigo_proveedor = $codigo_proveedor;
    }

    public function setNombreProveedor($nombre_proveedor) {
        $this->nombre_proveedor = $nombre_proveedor;
    }

    public function setContacto($contacto) {
        $this->contacto = $contacto;
    }

    public function setTelefono($telefono) {
        $this->telefono = $telefono;
    }

    public function setEmail($email) {
        $this->email = $email;
    }

    public function setDireccion($direccion) {
        $this->direccion = $direccion;
    }
}
?>