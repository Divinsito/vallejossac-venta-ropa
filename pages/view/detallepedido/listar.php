<!DOCTYPE html>
<html lang="es">
    
    <?php
        // Elaborado por Rojas Alonso
        $route = "../../../";
        $title = "Listado de Detalle de Pedidos";

        include("../../template/header.php");
    ?>
<body>
    <?php

        
        include("../../template/menubar.php");
        include("../../template/loadclase.php");

        $crud_cat = new CRUDDetallePedido();
        $rs = $crud_cat->ListarDetallePedido();
    ?>
    <div class="container">
        <header>
            <h1><i class="fas fa-shopping-bag"></i> <?=$title?></h1>
        </header>
        <section>
            <article>
                <div class="row justify-content-center">
                    <div class="col-md-12">
                        <table class="table">
                            <tr>
                                <th>Num</th>
                                <th>Código</th>
                                <th>Código Pedido</th>
                                <th>Producto</th>
                                <th>Talla</th>
                                <th>Cantidad</th>
                                <th>Precio Unitario</th>
                                <th>Subtotal</th>
                            </tr>
                            <?php
                            $i = 0;

                            foreach ($rs as $cat){
                                $i++;
                            
                            ?>
                            <tr>
                                <td><?=$i?></td>
                                <td><?=$cat->codigo_detalle?></td>
                                <td><?=$cat->codigo_pedido?></td>
                                <td><?=$cat->producto?></td>
                                <td><?=$cat->talla?></td>
                                <td><?=$cat->cantidad?></td>
                                <td><?=$cat->precio_unitario?></td>
                                <td><?=$cat->subtotal?></td>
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