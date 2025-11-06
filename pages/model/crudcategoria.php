    <?php

    class CRUDCategoria extends Conexion {
        public function ListarCategoria(){
            $arr_cat = null;

            $cn = $this->Conectar();

            $cad_sql = "select * from categorias";

            $snt = $cn->prepare($cad_sql);

            $snt->execute();

            $arr_cat = $snt->fetchAll(PDO::FETCH_OBJ);
            $cn = null;

            return $arr_cat;
        }
    }
    // Elaborado por Rojas Alonso
    ?>