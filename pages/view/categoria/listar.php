<!DOCTYPE html>
<html lang="es">
    
    <?php
        // Elaborado por Rojas Alonso
        $route = "../../../";
        $title = "Listado de Categorias";

        include("../../template/header.php");
    ?>
<body>
    <?php
        include("../../template/menubar.php");
        include("../../template/loadclase.php");

        $crud_cat = new CRUDCategoria();
        $rs = $crud_cat->ListarCategoria();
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
                                <th>Categoría</th>
                                <th>Descripción</th>
                            </tr>
                            <?php
                            $i = 0;

                            foreach ($rs as $cat){
                                $i++;
                            
                            ?>
                            <tr>
                                <td><?=$i?></td>
                                <td><?=$cat->codigo_categoria?></td>
                                <td><?=$cat->nombre_categoria?></td>
                                <td><?=$cat->descripcion?></td>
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