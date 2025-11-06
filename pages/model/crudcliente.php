<?php
// Elaborado por Rojas Alonso
class CRUDCliente extends Conexion
{

    // Listar todos los clientes
    public function ListarCliente()
    {
        $arr_cli = null;

        $cn = $this->Conectar();

        $cad_sql = "SELECT * FROM clientes";

        $snt = $cn->prepare($cad_sql);

        $snt->execute();

        $arr_cli = $snt->fetchAll(PDO::FETCH_OBJ);

        $cn = null;

        return $arr_cli;
    }

    // Buscar cliente por código
    public function BuscarClientePorCodigo($cod_cli)
    {
        $arr_cli = null;
        $cn = $this->Conectar();
        $sql = "CALL sp_buscar_cliente_por_codigo(:cod_cli);";
        $snt = $cn->prepare($sql);
        $snt->bindParam(":cod_cli", $cod_cli, PDO::PARAM_STR, 6);
        $snt->execute();
        $nr = $snt->rowCount();

        if ($nr > 0) {
            $arr_cli = $snt->fetch(PDO::FETCH_OBJ);
        }
        $cn = null;
        return $arr_cli;
    }

    // Mostrar cliente por código
    public function MostrarClientePorCodigo($cod_cli)
    {
        $arr_cli = null;
        $cn = $this->Conectar();
        $sql = "CALL sp_mostrar_cliente_por_codigo(:cod_cli);";
        $snt = $cn->prepare($sql);
        $snt->bindParam(":cod_cli", $cod_cli, PDO::PARAM_STR, 6);
        $snt->execute();

        $nr = $snt->rowCount();
        if ($nr > 0) {
            $arr_cli = $snt->fetch(PDO::FETCH_OBJ);
        }
        $cn = null;
        return $arr_cli;
    }

    public function ConsultarClientePorCodigo($codcli)
    {
        $arr_cli = null;
        $cn = $this->Conectar();
        $sql = "CALL sp_mostrar_cliente_por_codigo(:cod_cli);";
        $snt = $cn->prepare($sql);
        $snt->bindParam(":cod_cli", $codcli, PDO::PARAM_STR, 6);
        $snt->execute();
        if ($snt->rowCount() > 0) {
            $arr_cli = $snt->fetch(PDO::FETCH_OBJ);
        }
        $cn = null;
        echo json_encode($arr_cli);
    }


    // Registrar un nuevo cliente
    public function RegistrarCliente(Cliente $cliente)
    {
        try {
            $cn = $this->Conectar();
            $sql = "CALL sp_registrar_cliente(:cod_cli, :nom, :ape, :dni, :email, :tel, :dir);";
            $snt = $cn->prepare($sql);

            $snt->execute([
                ':cod_cli' => $cliente->getCodigoCliente(),
                ':nom'     => $cliente->getNombre(),
                ':ape'     => $cliente->getApellido(),
                ':dni'     => $cliente->getDni(),
                ':email'   => $cliente->getEmail(),
                ':tel'     => $cliente->getTelefono(),
                ':dir'     => $cliente->getDireccion()
            ]);

            $cn = null;
        } catch (PDOException $ex) {
            die($ex->getMessage());
        }
    }

    // Actualizar Cliente
    public function ActualizarCliente(Cliente $cliente)
    {
        try {
            $cn = $this->Conectar();
            $sql = "CALL sp_actualizar_cliente(:cod_cli, :nom, :ape, :dni, :email, :tel, :dir)";
            $snt = $cn->prepare($sql);

            $snt->execute([
                ':cod_cli' => $cliente->getCodigoCliente(),
                ':nom'     => $cliente->getNombre(),
                ':ape'     => $cliente->getApellido(),
                ':dni'     => $cliente->getDni(),
                ':email'   => $cliente->getEmail(),
                ':tel'     => $cliente->getTelefono(),
                ':dir'     => $cliente->getDireccion()
            ]);

            $cn = null;
        } catch (PDOException $ex) {
            die($ex->getMessage());
        }
    }

    // Borrar Cliente
    public function BorrarCliente($codcli)
    {
        try {
            $cn = $this->Conectar();

            $sql = "CALL sp_borrar_cliente(:cod_cli)";

            $snt = $cn->prepare($sql);

            $snt->bindParam(":cod_cli", $codcli);

            $snt->execute();

            $cn = null;
        } catch (PDOException $ex) {
            die($ex->getMessage());
        }
    }
    public function filtrarCliente($valor)
    {
        $arr_cli = null;

        $cn = $this->Conectar();

        $sql = "CALL sp_filtrar_por_cliente(:valor);";
        $snt = $cn->prepare($sql);
        $snt->bindParam(":valor", $valor, PDO::PARAM_STR, 40);
        $snt->execute();

        $arr_cli = $snt->fetchAll(PDO::FETCH_OBJ);
        $nr = $snt->rowCount();

        if ($nr > 0) {
            echo "<div class='table-responsive'>";
            echo "<table class='table table-hover table-sm table-success table-striped'>";
            echo "<tr class='table-primary'>";
            echo "<th>N°</th>";
            echo "<th>Código</th>";
            echo "<th>Nombre</th>";
            echo "<th>Apellido</th>";
            echo "<th>DNI</th>";
            echo "<th>Email</th>";
            echo "<th>Teléfono</th>";
            echo "<th>Dirección</th>";
            echo "<th>Fecha de Registro</th>";
            echo "</tr>";

            $i = 0; // Contador del número de registros

            foreach ($arr_cli as $cli) {
                $i++;
                echo "<tr>";
                echo "<td>" . $i . "</td>";
                echo "<td>" . $cli->codigo_cliente . "</td>";
                echo "<td>" . $cli->nombre . "</td>";
                echo "<td>" . $cli->apellido . "</td>";
                echo "<td>" . $cli->dni . "</td>";
                echo "<td>" . $cli->email . "</td>";
                echo "<td>" . $cli->telefono . "</td>";
                echo "<td>" . $cli->direccion . "</td>";
                echo "<td>" . $cli->fecha_registro . "</td>";
                echo "</tr>";
            }

            echo "</table>";
        } else {
            echo "<div class='alert alert-danger alert-dismissible fade show' role='alert'>";
            echo "No existen registros.";
            echo "<button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button>";
            echo "</div>";
        }

        $cn = null;
    }
}
