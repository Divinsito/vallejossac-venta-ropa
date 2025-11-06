<?php
// registrar_modal.php
$route = "../../../";
$title = "Registrar Cliente";
include("../../template/loadclase.php");
?>

<div class="card shadow-sm col-md-12">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5>Formulario de Registro</h5>
    </div>
    <div class="card-body">
        <form action="../../controller/ctr_cliente.php" method="POST" id="form_reg_cliente_modal">
            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="txt_cod_cli" class="form-label">Código:</label>
                        <input type="text" id="txt_cod_cli" name="txt_cod_cli" class="form-control" maxlength="6" required>
                    </div>
                    <div class="mb-3">
                        <label for="txt_nombre" class="form-label">Nombre:</label>
                        <input type="text" id="txt_nombre" name="txt_nombre" class="form-control" maxlength="50" required>
                    </div>
                    <div class="mb-3">
                        <label for="txt_apellido" class="form-label">Apellido:</label>
                        <input type="text" id="txt_apellido" name="txt_apellido" class="form-control" maxlength="50" required>
                    </div>
                    <div class="mb-3">
                        <label for="txt_dni" class="form-label">DNI:</label>
                        <input type="text" id="txt_dni" name="txt_dni" class="form-control" maxlength="20">
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="txt_email" class="form-label">Email:</label>
                        <input type="email" id="txt_email" name="txt_email" class="form-control" maxlength="100">
                    </div>
                    <div class="mb-3">
                        <label for="txt_telefono" class="form-label">Teléfono:</label>
                        <input type="text" id="txt_telefono" name="txt_telefono" class="form-control" maxlength="15">
                    </div>
                    <div class="mb-3">
                        <label for="txt_direccion" class="form-label">Dirección:</label>
                        <textarea id="txt_direccion" name="txt_direccion" class="form-control" rows="2"></textarea>
                    </div>
                </div>
            </div>
            <hr>
            <div class="text-end">
                <button type="submit" name="btn_registrar_cliente" class="btn btn-primary">
                    <i class="fas fa-save"></i> Grabar Información
                </button>
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                    <i class="fas fa-arrow-left"></i> Cerrar
                </button>
            </div>
        </form>
    </div>
</div>