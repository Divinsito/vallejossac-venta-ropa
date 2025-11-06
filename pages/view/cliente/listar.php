<!DOCTYPE html>
<html lang="es">
<?php
$route = "../../../";
$title = "Listado de Clientes";

include("../../template/header.php");
include("../../template/menubar.php");
include("../../template/loadclase.php");

// Instancia del CRUD de clientes
$crud_cli = new CRUDCliente();
$rs = $crud_cli->ListarCliente();
?>

<body>
    <div class="container my-4">
        <header class="mb-4 text-center">
            <h1><i class="fas fa-users"></i> <?= $title ?></h1>
        </header>

        <section>
            <div class="row justify-content-center">
                <div class="col-md-10 col-lg-8">
                    <div class="card shadow border-info">
                        <div class="card-header bg-info text-white d-flex justify-content-between align-items-center py-2 px-3">
                            <h6 class="mb-0">Clientes Registrados</h6>
                            <div class="d-flex align-items-center gap-2">
                                <a href="filtrar_cliente.php" class="btn btn-warning btn-sm text-dark py-1 px-2">
                                    <i class="fas fa-filter"></i> Filtrar
                                </a>

                                <a href="#" class="btn btn-success btn-sm text-white py-1 px-2 btn_registrar_modal">
                                    <i class="fas fa-plus-circle"></i> Registrar
                                </a>
                                <a href="#" class="btn btn-secondary btn-sm btn_consultar-client">
                                    <i class="fas fa-search"></i> Consultar
                                </a>
                            </div>
                        </div>


                        <div class="card-body p-2">
                            <div id="tabla" class="table-responsive">
                                <table class="table table-striped table-hover table-bordered border-info table-sm mb-0">
                                    <thead class="table-secondary">
                                        <tr>
                                            <th>N°</th>
                                            <th>Código</th>
                                            <th>Nombre</th>
                                            <th>Apellido</th>
                                            <th class="text-center">Acciones</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        $i = 0;
                                        if ($rs && (is_array($rs) || is_object($rs))) {
                                            foreach ($rs as $cli) {
                                                $i++;
                                        ?>
                                                <tr class="reg_cliente">
                                                    <td><?= $i ?></td>
                                                    <td class="codcli"><?= $cli->codigo_cliente ?></td>
                                                    <td class="nombre"><?= $cli->nombre ?></td>
                                                    <td><?= $cli->apellido ?></td>
                                                    <td class="text-center">
                                                        <a href="#" class="btn btn-dark btn-sm me-1 btn_mostrar" title="Mostrar">
                                                            <i class="fas fa-eye"></i>
                                                        </a>
                                                        <a href="#" class="btn btn-primary btn-sm me-1 btn_actualizar" title="Editar">
                                                            <i class="fas fa-edit"></i>
                                                        </a>
                                                        <a href="#" class="btn btn-danger btn-sm btn_borrar" title="Eliminar">
                                                            <i class="fas fa-trash"></i>
                                                        </a>
                                                    </td>
                                                </tr>
                                        <?php
                                            }
                                        } else {
                                            echo '<tr><td colspan="5" class="text-center text-danger">No se encontraron clientes o hubo un error de conexión.</td></tr>';
                                        }
                                        ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>

    <!-- Modal para borrar cliente -->
    <div class="modal fade" id="md_borrar" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header bg-danger text-white">
                    <h4 class="modal-title"><i class="fas fa-trash-alt"></i> Borrar Cliente</h4>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body text-center">
                    <h5>¿Seguro de borrar este cliente?</h5>
                    <p><strong>Código:</strong> <span class="lbl_codcli"></span><br>
                        <strong>Nombre:</strong> <span class="lbl_nombre"></span> <br>
                        <strong>Apellido:</strong> <span class="lbl_apellido"></span>
                    </p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cerrar</button>
                    <a href="#" class="btn_borrar btn btn-outline-danger">Borrar</a>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal para mostrar cliente -->
    <div class="modal fade" id="md_mostrar" tabindex="-1" aria-labelledby="modalMostrarLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header bg-dark text-white">
                    <h5 class="modal-title"><i class="fas fa-eye"></i> Información del Cliente</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body" id="modal-body-content">
                    <!-- Aquí se cargará mostrar_modal.php -->
                </div>
                <div class="modal-footer text-end">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal para registrar cliente -->
    <div class="modal fade" id="md_registrar" tabindex="-1" aria-labelledby="modalRegistrarLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header bg-success text-white">
                    <h5 class="modal-title"><i class="fas fa-plus-circle"></i> Registrar Cliente</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body" id="modal-body-registrar">
                    <!-- Aquí se cargará registrar_modal.php -->
                </div>
            </div>
        </div>
    </div>

    <!-- Modal para actualizar cliente -->
    <div class="modal fade" id="md_actualizar" tabindex="-1" aria-labelledby="modalActualizarLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title"><i class="fas fa-edit"></i> Actualizar Cliente</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body" id="modal-body-actualizar">
                    <!-- Aquí se cargará actualizar_modal.php -->
                </div>
            </div>
        </div>
    </div>

    <?php include("../../template/footer.php"); ?>
</body>

</html>