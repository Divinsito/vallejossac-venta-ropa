<!DOCTYPE html>
<html lang="es">
<?php

$route = "../../../";
$title = "Información del Cliente";

include("../../template/header.php");
include("../../template/loadclase.php");

$cod_cli = $_GET["codcli"] ?? null;
$cliente = null;

if ($cod_cli) {
    $crud_cli = new CRUDCliente();
    $cliente = $crud_cli->MostrarClientePorCodigo($cod_cli);
}
?>

<body>
    <?php include("../../template/menubar.php"); ?>
    <div class="container">
        <header class="my-4">
            <h1><i class="fas fa-eye"></i> <?= $title ?></h1>
        </header>

        <section>
            <article>
                <div class="card shadow-sm col-md-10 col-lg-8 mx-auto">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5>Detalle del Cliente</h5>
                        <a href="listar.php" class="btn btn-outline-secondary btn-sm">
                            <i class="fas fa-arrow-left"></i> Regresar
                        </a>
                    </div>

                    <?php if ($cliente): ?>
                        <div class="card-body">
                            <div class="row">
                                <!-- Columna Izquierda -->
                                <div class="col-md-6">
                                    <p class="mb-2">
                                        <strong class="d-block text-muted">Código:</strong>
                                        <span><?= $cliente->codigo_cliente ?></span>
                                    </p>
                                    <p class="mb-2">
                                        <strong class="d-block text-muted">Nombre:</strong>
                                        <span><?= $cliente->nombre ?></span>
                                    </p>
                                    <p class="mb-2">
                                        <strong class="d-block text-muted">Apellido:</strong>
                                        <span><?= $cliente->apellido ?></span>
                                    </p>
                                    <p class="mb-2">
                                        <strong class="d-block text-muted">DNI:</strong>
                                        <span><?= $cliente->dni ?></span>
                                    </p>
                                </div>
                                <!-- Columna Derecha -->
                                <div class="col-md-6">
                                    <p class="mb-2">
                                        <strong class="d-block text-muted">Email:</strong>
                                        <span><?= $cliente->email ?></span>
                                    </p>
                                    <p class="mb-2">
                                        <strong class="d-block text-muted">Teléfono:</strong>
                                        <span><?= $cliente->telefono ?></span>
                                    </p>
                                    <p class="mb-2">
                                        <strong class="d-block text-muted">Dirección:</strong>
                                        <span><?= $cliente->direccion ?></span>
                                    </p>
                                    <p class="mb-2">
                                        <strong class="d-block text-muted">Fecha Registro:</strong>
                                        <span><?= $cliente->fecha_registro ?></span>
                                    </p>
                                </div>
                            </div>
                        </div>
                    <?php else: ?>
                        <div class="card-body">
                            <div class="alert alert-danger" role="alert">
                                No se encontró el cliente con el código <strong><?= $cod_cli ?></strong>.
                            </div>
                        </div>
                    <?php endif; ?>

                    <div class="card-footer text-center">
                        © Desarrollo de Aplicaciones Web
                    </div>
                </div>
            </article>
        </section>

        <?php include("../../template/footer.php"); ?>
    </div>
</body>
</html>
