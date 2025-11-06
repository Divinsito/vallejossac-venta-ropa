<?php
class CRUDTalla extends Conexion
{
    public function ListarTalla()
    {
        $arr_talla = null;
        $cn = $this->Conectar();
        $cad_sql = "select * from tallas;";
        $snt = $cn->prepare($cad_sql);
        $snt->execute();

        $arr_talla = $snt->fetchAll(PDO::FETCH_OBJ);
        $cn = null;

        return $arr_talla;
    }
}
