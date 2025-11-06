<?php
class CRUDPedido extends Conexion
{
    // Listar todos los pedidos
    public function ListarPedido()
    {
        $arr_ped = null;
        $cn = $this->Conectar();
        $sql = "CALL sp_listar_pedidos()";
        $snt = $cn->prepare($sql);
        $snt->execute();
        $arr_ped = $snt->fetchAll(PDO::FETCH_OBJ);
        $cn = null;
        return $arr_ped;
    }

    // Buscar pedido por código
    public function BuscarPedidoPorCodigo($cod_ped)
    {
        $arr_ped = null;
        $cn = $this->Conectar();
        $sql = "CALL sp_mostrar_pedido_por_codigo(:cod_ped)";
        $snt = $cn->prepare($sql);
        $snt->bindParam(":cod_ped", $cod_ped, PDO::PARAM_STR, 6);
        $snt->execute();
        if ($snt->rowCount() > 0) {
            $arr_ped = $snt->fetch(PDO::FETCH_OBJ);
        }
        $cn = null;
        return $arr_ped;
    }

    // Mostrar pedido por código
    public function MostrarPedidoPorCodigo($cod_ped)
    {
        $arr_ped = null;
        $cn = $this->Conectar();
        $sql = "CALL sp_mostrar_pedido_por_codigo(:cod_ped)";
        $snt = $cn->prepare($sql);
        $snt->bindParam(":cod_ped", $cod_ped, PDO::PARAM_STR, 6);
        $snt->execute();
        if ($snt->rowCount() > 0) {
            $arr_ped = $snt->fetch(PDO::FETCH_OBJ);
        }
        $cn = null;
        return $arr_ped;
    }

    public function ConsultarPedidoPorCodigo($codped)
    {
        $arr_ped = null;
        $cn = $this->Conectar();
        $sql = "CALL sp_mostrar_pedido_por_codigo(:cod_ped)";
        $snt = $cn->prepare($sql);
        $snt->bindParam(":cod_ped", $codped, PDO::PARAM_STR, 6);
        $snt->execute();
        if ($snt->rowCount() > 0) {
            $arr_ped = $snt->fetch(PDO::FETCH_OBJ);
        }
        $cn = null;
        echo json_encode($arr_ped);
    }

    // Registrar un nuevo pedido
    public function RegistrarPedido(Pedido $pedido)
    {
        try {
            $cn = $this->Conectar();
            $sql = "CALL sp_registrar_pedido(:cod_ped, :cod_cli, :fecha, :estado, :metodo, :total)";
            $snt = $cn->prepare($sql);
            $snt->execute([
                ':cod_ped' => $pedido->getCodigoPedido(),
                ':cod_cli' => $pedido->getCodigoCliente(),
                ':fecha'   => $pedido->getFechaPedido(),
                ':estado'  => $pedido->getEstado(),
                ':metodo'  => $pedido->getMetodoPago(),
                ':total'   => $pedido->getTotal()
            ]);
            $cn = null;
        } catch (PDOException $ex) {
            die($ex->getMessage());
        }
    }

    // Actualizar Pedido
    public function ActualizarPedido(Pedido $pedido)
    {
        try {
            $cn = $this->Conectar();
            $sql = "CALL sp_actualizar_pedido(:cod_ped, :cod_cli, :fecha, :estado, :metodo, :total)";
            $snt = $cn->prepare($sql);
            $snt->execute([
                ':cod_ped' => $pedido->getCodigoPedido(),
                ':cod_cli' => $pedido->getCodigoCliente(),
                ':fecha'   => $pedido->getFechaPedido(),
                ':estado'  => $pedido->getEstado(),
                ':metodo'  => $pedido->getMetodoPago(),
                ':total'   => $pedido->getTotal()
            ]);
            $cn = null;
        } catch (PDOException $ex) {
            die($ex->getMessage());
        }
    }

    // Borrar Pedido
    public function BorrarPedido($codped)
    {
        try {
            $cn = $this->Conectar();
            $sql = "CALL sp_borrar_pedido(:cod_ped)";
            $snt = $cn->prepare($sql);
            $snt->bindParam(":cod_ped", $codped);
            $snt->execute();
            $cn = null;
        } catch (PDOException $ex) {
            die($ex->getMessage());
        }
    }

    public function filtrarPedido($valor)
    {
        try {
            $cn = $this->Conectar();
            $sql = "CALL sp_filtrar_pedido_por_codigo(:valor)";
            $snt = $cn->prepare($sql);
            $snt->bindParam(":valor", $valor);
            $snt->execute();
            $arr_ped = $snt->fetchAll(PDO::FETCH_OBJ);

            if ($snt->rowCount() > 0) {
                echo "<table class='table table-hover table-sm table-striped'>";
                echo "<thead><tr>";
                echo "<th>Código</th>";
                echo "<th>Cliente</th>";
                echo "<th>Estado</th>";
                echo "<th class='text-center'>Acciones</th>";
                echo "</tr></thead><tbody>";

                foreach ($arr_ped as $ped) {
                    echo "<tr class='reg_pedido'>";
                    echo "<td class='codped'>{$ped->codigo_pedido}</td>";
                    echo "<td>{$ped->nombre_cliente}</td>";
                    echo "<td>{$ped->estado}</td>";
                    echo "<td class='text-center'>";
                    echo "<a href='#' class='btn btn-dark btn-sm me-1 btn_mostrar'><i class='fas fa-eye'></i></a>";
                    echo "<a href='#' class='btn btn-primary btn-sm me-1 btn_actualizar'><i class='fas fa-edit'></i></a>";
                    echo "<a href='#' class='btn btn-danger btn-sm btn_borrar'><i class='fas fa-trash'></i></a>";
                    echo "</td></tr>";
                }
                echo "</tbody></table>";
            } else {
                echo "<div class='alert alert-warning'>No se encontraron resultados.</div>";
            }
            $cn = null;
        } catch (PDOException $ex) {
            echo "<div class='alert alert-danger'>Error: " . $ex->getMessage() . "</div>";
        }
    }
}
