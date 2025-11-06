<?php

class CRUDDetallePedido extends Conexion {
    
    public function ListarDetallePedido(){
        $arr_com = null;

        $cn = $this->Conectar();

        $cad_sql = "call sp_listar_detalle_pedidos;";

        $snt = $cn->prepare($cad_sql);

        $snt->execute();

        $arr_com = $snt->fetchAll(PDO::FETCH_OBJ);
        $cn = null;

        return $arr_com;
    }
    
    
    public function ListarDetallePorCodigoPedido($cod_ped) 
    {
        $arr_detalle = null;
        $cn = $this->Conectar();

        // OPCIÓN A: Usando un Stored Procedure (si ya lo tienes)
        $cad_sql = "call sp_listar_detalle_por_pedido(:cod_ped);"; 
        
        /* // OPCIÓN B: Usando un query SQL directo si no tienes el SP (RECOMENDADO si la tabla 'detallepedido' tiene la FK codigo_pedido)
        $cad_sql = "SELECT dp.*, p.nombre AS nombre_producto 
                    FROM detallepedido dp
                    JOIN producto p ON dp.id_producto = p.id_producto
                    WHERE dp.codigo_pedido = :cod_ped";
        */

        $snt = $cn->prepare($cad_sql);
        
        // Asignación de parámetros
        $snt->bindParam(':cod_ped', $cod_ped, PDO::PARAM_STR);
        $snt->execute();

        $arr_detalle = $snt->fetchAll(PDO::FETCH_OBJ);
        $cn = null;

        return $arr_detalle;
    }

    // Aquí irían los métodos de RegistrarDetalle, BorrarDetalle, etc.
}