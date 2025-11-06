<?php

class CRUDProducto extends Conexion
{
    public function ListarProducto()
    {
        $arr_prod = null;

        $cn = $this->Conectar();

        $cad_sql = "select * from productos";

        $snt = $cn->prepare($cad_sql);

        $snt->execute();

        $arr_prod = $snt->fetchAll(PDO::FETCH_OBJ);
        $cn = null;

        return $arr_prod;
    }
}
