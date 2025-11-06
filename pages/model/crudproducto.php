<?php

class CRUDProducto extends Conexion
{
    public function ListarProducto()
    {
        $arr_prod = null;

        $cn = $this->Conectar();

        $cad_sql = "Select * from productos;";

        $snt = $cn->prepare($cad_sql);

        $snt->execute();

        $arr_prod = $snt->fetchAll(PDO::FETCH_OBJ);
        $cn = null;

        return $arr_prod;
    }
 
    public function BuscarProductoPorCodigo($cod_prod)
    {
        $arr_prod = null;
        $cn = $this->Conectar();
        $sql = "call sp_buscar_producto_por_codigo(:cod_prod);";
        $snt = $cn->prepare($sql);
        $snt->bindParam(":cod_prod", $cod_prod, PDO::PARAM_STR, 5);
        $snt->execute();
        $nr = $snt->rowCount();

        if ($nr > 0) {
            $arr_prod = $snt->fetch(PDO::FETCH_OBJ);
        }

        $cn = null;

        return $arr_prod;
    }

    public function MostrarProductoPorCodigo($cod_prod)
    {
        $arr_prod = null;
        $cn = $this->Conectar();

        $sql = "call sp_mostrar_producto_por_codigo(:cod_prod)";
        $snt = $cn->prepare($sql);
        $snt->bindParam(":cod_prod", $cod_prod, PDO::PARAM_STR, 5);
        $snt->execute();

        $nr = $snt->rowCount();

        if ($nr > 0) {
            $arr_prod = $snt->fetch(PDO::FETCH_OBJ);
        }

        $cn = null;
        return $arr_prod;
    }

    public function RegistrarProducto(Producto $producto)
    {
        try {
            $cn = $this->Conectar();

            $sql = "call sp_registrar_producto(:cod_prod, :prod, :cst, :gnc, :stk, :cod_mar, :cod_cat);";

            $snt = $cn->prepare($sql);

            $snt->execute([
                ':cod_prod' => $producto->getCodigoProducto(),
                ':prod'     => $producto->getNombreProducto(),
                ':cst'      => $producto->getDescripcion(),
                ':gnc'      => $producto->getReferencia(),
                ':stk'      => $producto->getPrecioCosto(),
                ':cod_mar'  => $producto->getPrecioVenta(),
                ':cod_cat'  => $producto->getIdProveedor(),
                ':cod_cat'  => $producto->getIdCategoria()
            ]);
             
            
            $cn = null;
        } catch (PDOException $ex) {
            die($ex->getMessage());
        }
           
    }
        
}
?>