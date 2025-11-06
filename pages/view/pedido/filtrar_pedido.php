<!DOCTYPE html>
<html lang="es">
<?php
// Ruta relativa desde esta página hacia la raíz del proyecto
$route = "../../../";
$title = "Aplicación de Ventas - Filtrar Pedidos";
include("../../template/header.php");
include("../../template/menubar.php");
include("../../template/loadclase.php");
?>

<body class="bg-light">

    <div class="container py-4">
        <header class="text-center mb-4">
            <h1 class="fw-bold text-primary">
                <i class="fas fa-filter"></i> Filtrar Pedidos
            </h1>
            <p class="text-muted">Busca pedidos por código, cliente, estado o fecha y visualiza sus datos registrados.</p>
        </header>

        <article class="row justify-content-center">
            <div class="col-md-10 col-lg-8">
                <div class="card shadow-lg border-0 rounded-3">
                    <div class="card-header bg-primary text-white text-center fw-semibold">
                        <i class="fas fa-shopping-cart"></i> Datos del Pedido
                    </div>

                    <div class="card-body bg-white">
                        <form id="frm_filtrar_ped" name="frm_filtrar_ped" method="post" class="mb-4">
                            <div class="mb-3 text-center">
                                <label for="txt_valor" class="form-label fw-semibold">
                                    Ingrese valor a buscar
                                </label>
                                <input
                                    type="text"
                                    class="form-control form-control-lg text-center shadow-sm"
                                    id="txt_valor"
                                    name="txt_valor"
                                    placeholder="Ejemplo: PD0001, PENDIENTE"
                                    maxlength="40"
                                    autofocus />
                                <div class="form-text text-center text-muted mt-1">
                                    Presiona <strong>Enter</strong> o haz clic en Filtrar.
                                </div>
                                <div class="mt-3 text-center">
                                    <button type="button" class="btn btn-outline-success shadow-sm" id="btn_filtrar_pedido">
                                        <i class="fas fa-search"></i> Filtrar
                                    </button>
                                    <a class="btn btn-outline-primary shadow-sm" href="filtrar_pedido.php">
                                        <i class="fas fa-file"></i> Nuevo
                                    </a>
                                </div>
                            </div>
                        </form>

                        <section class="mt-3 tabla" id="tabla_resultados">
                            <!-- Aquí se mostrarán los resultados filtrados -->
                        </section>
                    </div>

                    <div class="card-footer bg-light text-center">
                        <a href="listar.php" class="btn btn-outline-secondary shadow-sm">
                            <i class="fas fa-arrow-circle-left"></i> Regresar
                        </a>
                    </div>
                </div>
            </div>
        </article>
    </div>

    <?php include("../../template/footer.php"); ?>
</body>
</html>