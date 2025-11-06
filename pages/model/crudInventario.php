<?php
class CRUDInventario extends Conexion
{
    public function ListarInventario(){
        $arr_inv = null;

        $cn = $this->Conectar();

        $cad_sql = "CALL sp_listar_inventario()";

        $snt = $cn->prepare($cad_sql);

        $snt->execute();

        $arr_inv = $snt->fetchAll(PDO::FETCH_OBJ);
        $cn = null;

        return $arr_inv;
    }

    
}
?>