<!DOCTYPE html>
<html lang="es">
<?php

$route = "../../../";

$title = "Listado de Productos";

include("../../template/header.php");
include("../../template/menubar.php");
include("../../template/loadclase.php");

// Asegúrate de que CRUDProducto esté definido y ListarProducto funcione.
$crud_prod = new CRUDProducto();
$rs = $crud_prod->ListarProducto();
?>

<body>

    <div class="container-fluid">
        <header class="my-4">
            <h1><i class="fas fa-boxes"></i> <?= $title ?></h1>
        </header>

        <section>
            <article>
                <div class="card shadow-lg border-info">
                    <div class="card-header bg-info text-white d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">Productos Registrados</h5>

                        <div>
                            <a href="registar.php" class="btn btn-warning btn-sm text-dark">
                                <i class="fas fa-plus-circle"></i> Registrar
                            </a>

                            <a href="#" class="btn btn-outline-dark btn-sm">
                                <i class="fas fa-search"></i> Consultar
                            </a>
                            <a href="#" class="btn btn-outline-dark btn-sm">
                                <i class="fas fa-filter"></i> Filtrar
                            </a>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-striped table-hover table-bordered border-info table-sm">
                                <thead class="table-secondary"> 
                                    <tr>
                                        <th>N°</th>
                                        <th>Código</th>
                                        <th>Producto</th>
                                        <th>Stock</th>
                                        <th>Precio (S/)</th>
                                        <th>Marca</th>
                                        <th>Categoría</th>
                                        <th class="text-center">Acciones</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $i = 0;
                                    // Verifica si $rs es un array o iterable antes de usar foreach
                                    if (is_array($rs) || is_object($rs)) {
                                        foreach ($rs as $prod) {
                                            $i++;
                                    ?>
                                                <tr>
                                                    <td><?= $i ?></td>
                                                    <td><?= $prod->codigo_producto ?></td>
                                                    <td><?= $prod->producto ?></td>
                                                    <td><?= $prod->stock ?></td>
                                                    <td><?= $prod->precio ?></td>
                                                    <td><?= $prod->marca ?></td>
                                                    <td><?= $prod->categoria ?></td>
                                                    <td class="text-center">
                                                        <a href="mostrar.php?codprod=<?= $prod->codigo_producto ?>" class="btn btn-dark btn-sm me-1" title="Mostrar">
                                                            <i class="fas fa-eye"></i>
                                                        </a>
                                                        <a href="#" class="btn btn-primary btn-sm me-1" title="Editar">
                                                            <i class="fas fa-edit"></i>
                                                        </a>
                                                        <a href="#" class="btn btn-danger btn-sm" title="Eliminar">
                                                            <i class="fas fa-trash"></i>
                                                        </a>
                                                    </td>
                                                </tr>
                                    <?php
                                        }
                                    } else {
                                        // Manejo de error si $rs no es un resultado válido
                                        echo '<tr><td colspan="8" class="text-center text-danger">No se encontraron productos o hubo un error de conexión.</td></tr>';
                                    }
                                    ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </article>
        </section>

        <?php include("../../template/footer.php"); ?>
    </div>
</body>

</html>