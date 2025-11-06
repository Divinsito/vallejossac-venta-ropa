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
                    <div class="col-md-8">
                        <table class="table table-hover table-sm table-striped">
                            <thead>
                                <tr class="table">
                                    <th>Num.</th>
                                    <th>Código</th>
                                    <th>Producto</th>
                                    <th>Talla</th>
                                    <th>Cantidad</th>
                                </tr>
                            </thead>
                            <tbody>
                            <?php
                            $i = 0;
                            foreach ($rs as $inv){
                                $i++;
                            ?>
                            <tr class="reg_inventario">
                                <td><?=$i?></td>
                                <td class="codinv"><?=$inv->codigo_inventario?></td>
                                <td><?=$inv->producto?></td>
                                <td><?=$inv->talla?></td>
                                <td><?=$inv->cantidad?></td>
                            </tr>
                            <?php
                                }
                            ?>
                            </tbody>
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