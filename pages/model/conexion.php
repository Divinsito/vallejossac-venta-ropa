<?php
    class Conexion{
        private $server = "localhost";
        private $db = "bd_venta_ropa";
        private $user = "root";
        private $psw = "5950163";

        public function Conectar() {
            try {
                $conexion = new PDO("mysql:host=$this->server; dbname=$this->db;", $this->user, $this->psw);

                $conexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

                return $conexion;
                //echo "BD conectada";
            } catch(PDOException $ex) {
                echo "Existen errores: ".$ex->getMessage();

            }
        }

    }

    // Instancia a la conexion
    $cnx = new conexion();
    $cnx->Conectar();

?>