<?php
class CRUDTalla extends Conexion
{
    public function ListarTallas()
    {
        $arr_tallas = null;
        $cn = $this->Conectar();
        $cad_sql = "select * from tallas";
        $snt = $cn->prepare($cad_sql);
        $snt->execute();

        $arr_tallas = $snt->fetchAll(PDO::FETCH_OBJ);
        $cn = null;

        return $arr_tallas;
    }
}
