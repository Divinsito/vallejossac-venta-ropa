<!DOCTYPE html>
<html lang="es">
<?php
$route = "../../../";
$title = "Listado de Proveedores";

include("../../template/header.php");
?>

<body>
    <?php
    include("../../template/menubar.php");
    include("../../template/loadclase.php");

    $crud_prov = new CRUDProveedor();
    $rs = $crud_prov->ListarProveedor();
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
                                <th>Nombre</th>
                                <th>Contacto</th>
                                <th>Telefono</th>
                                <th>Email</th>
                                <th>Dirección</th>
                            </tr>
                            <?php
                            $i = 0;

                            foreach ($rs as $prov) {
                                $i++;

                            ?>
                                <tr>
                                    <td><?= $i ?></td>
                                    <td><?= $prov->codigo_proveedor?></td>
                                    <td><?= $prov->nombre_proveedor?></td>
                                    <td><?= $prov->contacto?></td>
                                    <td><?= $prov->telefono?></td>
                                    <td><?= $prov->email?></td>
                                    <td><?= $prov->direccion?></td>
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