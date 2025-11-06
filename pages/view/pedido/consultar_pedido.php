<!DOCTYPE html>
<html lang="es">
<?php 
    // Ruta relativa desde esta página hacia la raíz del proyecto
    $route = "../../../"; 
    $title = "Aplicación de Ventas - Consultar Pedido";
    include("../../template/header.php");
    include("../../template/menubar.php");
    include("../../template/loadclase.php");
?>
<body class="bg-light">

    <div class="container py-4">
        <header class="text-center mb-4">
            <h1 class="fw-bold text-primary">
                <i class="fas fa-search"></i> Consultar Pedido
            </h1>
            <p class="text-muted">Busca un pedido por su código y visualiza su información registrada.</p>
        </header>

        <article class="row justify-content-center">
            <div class="col-md-10 col-lg-8">
                <div class="card shadow-lg border-0 rounded-3">
                    <div class="card-header bg-primary text-white text-center fw-semibold">
                        <i class="fas fa-shopping-cart"></i> Datos del Pedido
                    </div>

                    <div class="card-body bg-white">
                        <form id="frm_consultar_ped" name="frm_consultar_ped" method="post" class="mb-4">
                            <div class="mb-3 text-center">
                                <label for="txt_codped" class="form-label fw-semibold">
                                    Código del Pedido
                                </label>
                                <input 
                                    type="text" 
                                    class="form-control form-control-lg text-center shadow-sm" 
                                    id="txt_codped" 
                                    name="txt_codped" 
                                    placeholder="Ejemplo: PD0001" 
                                    maxlength="6" 
                                    autofocus
                                    onkeydown="if(event.key === 'Enter'){ event.preventDefault(); this.blur(); }"
                                />
                                <div class="form-text text-center text-muted mt-1">
                                    Presiona <strong>Enter</strong> o sal del campo para consultar.
                                </div>
                            </div>
                        </form>

                        <div class="border-top pt-3">
                            <div class="row g-3">
                                <div class="col-sm-6">
                                    <h6 class="fw-bold mb-1 text-secondary">Cliente</h6>
                                    <p class="nombre_cliente mb-0 text-dark ps-2">&nbsp;</p>
                                </div>
                                <div class="col-sm-6">
                                    <h6 class="fw-bold mb-1 text-secondary">Fecha Pedido</h6>
                                    <p class="fecha_pedido mb-0 text-dark ps-2">&nbsp;</p>
                                </div>

                                <div class="col-sm-6">
                                    <h6 class="fw-bold mb-1 text-secondary">Estado</h6>
                                    <p class="estado mb-0 text-dark ps-2">&nbsp;</p>
                                </div>
                                <div class="col-sm-6">
                                    <h6 class="fw-bold mb-1 text-secondary">Método de Pago</h6>
                                    <p class="metodo_pago mb-0 text-dark ps-2">&nbsp;</p>
                                </div>

                                <div class="col-sm-12">
                                    <h6 class="fw-bold mb-1 text-secondary">Total</h6>
                                    <p class="total mb-0 text-dark ps-2">&nbsp;</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="card-footer bg-light text-center">
                        <div class="d-flex justify-content-center gap-3">
                            <a href="listar.php" class="btn btn-outline-secondary shadow-sm">
                                <i class="fas fa-arrow-circle-left"></i> Regresar
                            </a>
                            <a href="consultar_pedido.php" class="btn btn-outline-primary shadow-sm">
                                <i class="fas fa-file"></i> Nueva Consulta
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </article>
    </div>

    <?php include("../../template/footer.php"); ?>
</body>
</html>
