<!DOCTYPE html>
<html lang="es">

<?php

$route = "../../../";
$title = "Listado de Productos";

include("../../template/header.php");
?>

<body>
    <?php
    include("../../template/menubar.php");
    include("../../template/loadclase.php");

    $crud_prod = new CRUDProducto();
    $rs = $crud_prod->ListarProducto();
    ?>
    <div class="container">
        <header>
            <h1><i class="fas fa-shopping-bag"></i> <?= $title ?></h1>
        </header>
        <section>
            <article>
                <div class="row justify-content-center">
                    <div class="col-md-10">
                        <table class="table">
                            <tr>
                                <th>Núm.</th>
                                <th>Código</th>
                                <th>Producto</th>
                                <th>Descripcion</th>
                                <th>Referencia</th>
                                <th>Costo</th>
                                <th>Venta</th>
                                <th>Categoria</th>
                                <th>Proveedor</th>
                            </tr>
                            <?php
                            $i = 0;

                            foreach ($rs as $prod) {
                                $i++;
                            ?>
                                <tr>
                                <tr>
                                    <td><?= $i ?></td>
                                    <td><?= $prod->codigo_producto?></td>
                                    <td><?= $prod->nombre_producto?></td>
                                    <td><?= $prod->descripcion?></td>
                                    <td><?= $prod->referencia?></td>
                                    <td><?= $prod->precio_costo?></td>
                                    <td><?= $prod->precio_venta?></td>
                                    <td><?= $prod->id_categoria?></td>
                                    <td><?= $prod->id_proveedor?></td>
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