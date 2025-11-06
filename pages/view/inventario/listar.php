<!DOCTYPE html>
<html lang="es">
    <?php
        $route = "../../../";
        $title = "Listado de Inventario";

        include("../../template/header.php");
    ?>
<body>
    <?php
        include("../../template/menubar.php");
        include("../../template/loadclase.php");

        $crud_inv = new CRUDInventario();
        $rs = $crud_inv->ListarInventario();
    ?>
    <div class="container">
        <header>
            <h1><i class="fas fa-shopping-bag"></i> <?=$title?></h1>
        </header>
        <section>
            <article>
                <div class="row justify-content-center">
                    <div class="col-md-6">
                        <table class="table">
                            <tr>
                                <th>Núm.</th>
                                <th>Código</th>
                                <th>id_producto</th>
                                <th>id_talla</th>
                                <th>cantidad</th>
                            </tr>
                            <?php
                            $i = 0;

                            foreach ($rs as $inv){
                                $i++;
                            
                            ?>
                            <tr>
                                <td><?=$i?></td>
                                <td><?=$inv->codigo_inventario?></td>
                                <td><?=$inv->id_producto?></td>
                                <td><?=$inv->id_talla?></td>
                                <td><?=$inv->cantidad?></td>
                            </tr>
                            <?php
                                }
                            ?>
                        </table>
                    </div>
                </div>
            </article>
        </section>
        <?php
            include("../../template/footer.php");
        ?>
    </div>
    
</body>

</html>