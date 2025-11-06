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
    
    
}