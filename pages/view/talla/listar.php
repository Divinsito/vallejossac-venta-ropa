<!DOCTYPE html>
<html lang="es">
<?php
$route = "../../../";
$title = "Listado de Tallas";

include("../../template/header.php");
?>

<body>
    <?php
    include("../../template/menubar.php");
    include("../../template/loadclase.php");

    $crud_talla = new CRUDTalla();
    $rs = $crud_talla->ListarTalla();
    ?>
    <div class="container">
        <header>
            <h1><i class="fas fa-shopping-basket"></i> <?= $title ?></h1>
        </header>

        <section>
            <article>
                <div class="row justify-content-center">
                    <div class="col-md-10">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>N°</th>
                                    <th>Código Talla</th>
                                    <th>Nombre</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $i = 0;
                                foreach ($rs as $talla) {
                                    $i++;
                                ?>
                                    <tr>
                                        <td><?= $i ?></td>
                                        <td><?= $talla->codigo_talla ?></td>
                                        <td><?= $talla->nombre_talla ?></td>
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

        <?php include("../../template/footer.php"); ?>
    </div>
</body>

</html>