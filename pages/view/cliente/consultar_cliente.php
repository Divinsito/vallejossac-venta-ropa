<!DOCTYPE html>
<html lang="es">
<?php 
    // Ruta relativa desde esta página hacia la raíz del proyecto
    $route = "../../../"; 
    $title = "Aplicación de Ventas - Consultar Cliente";
    include("../../template/header.php");
    include("../../template/menubar.php");
    include("../../template/loadclase.php");
?>
<body class="bg-light">

    <div class="container py-4">
        <header class="text-center mb-4">
            <h1 class="fw-bold text-primary">
                <i class="fas fa-search"></i> Consultar Cliente
            </h1>
            <p class="text-muted">Busca un cliente por su código y visualiza su información registrada.</p>
        </header>

        <article class="row justify-content-center">
            <div class="col-md-10 col-lg-8">
                <div class="card shadow-lg border-0 rounded-3">
                    <div class="card-header bg-primary text-white text-center fw-semibold">
                        <i class="fas fa-id-card"></i> Datos del Cliente
                    </div>

                    <div class="card-body bg-white">
                        <form id="frm_consultar_cli" name="frm_consultar_cli" method="post" class="mb-4">
                            <div class="mb-3 text-center">
                                <label for="txt_codcli" class="form-label fw-semibold">
                                    Código del Cliente
                                </label>
                                <input 
                                    type="text" 
                                    class="form-control form-control-lg text-center shadow-sm" 
                                    id="txt_codcli" 
                                    name="txt_codcli" 
                                    placeholder="Ejemplo: CL0001" 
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
                                    <h6 class="fw-bold mb-1 text-secondary">Nombre</h6>
                                    <p class="nombre mb-0 text-dark ps-2">&nbsp;</p>
                                </div>
                                <div class="col-sm-6">
                                    <h6 class="fw-bold mb-1 text-secondary">Apellido</h6>
                                    <p class="apellido mb-0 text-dark ps-2">&nbsp;</p>
                                </div>

                                <div class="col-sm-6">
                                    <h6 class="fw-bold mb-1 text-secondary">DNI</h6>
                                    <p class="dni mb-0 text-dark ps-2">&nbsp;</p>
                                </div>
                                <div class="col-sm-6">
                                    <h6 class="fw-bold mb-1 text-secondary">Email</h6>
                                    <p class="email mb-0 text-dark ps-2">&nbsp;</p>
                                </div>

                                <div class="col-sm-6">
                                    <h6 class="fw-bold mb-1 text-secondary">Teléfono</h6>
                                    <p class="telefono mb-0 text-dark ps-2">&nbsp;</p>
                                </div>
                                <div class="col-sm-6">
                                    <h6 class="fw-bold mb-1 text-secondary">Dirección</h6>
                                    <p class="direccion mb-0 text-dark ps-2">&nbsp;</p>
                                </div>

                                <div class="col-sm-12">
                                    <h6 class="fw-bold mb-1 text-secondary">Fecha de Registro</h6>
                                    <p class="fecha_registro mb-0 text-dark ps-2">&nbsp;</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="card-footer bg-light text-center">
                        <div class="d-flex justify-content-center gap-3">
                            <a href="listar.php" class="btn btn-outline-secondary shadow-sm">
                                <i class="fas fa-arrow-circle-left"></i> Regresar
                            </a>
                            <a href="consultar_cliente.php" class="btn btn-outline-primary shadow-sm">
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
