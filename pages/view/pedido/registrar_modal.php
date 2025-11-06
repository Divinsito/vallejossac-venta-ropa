<?php
// registrar_modal.php
$route = "../../../";
$title = "Registrar Pedido";
include("../../template/loadclase.php");

// Obtener lista de clientes para el select
$crud_cli = new CRUDCliente();
$clientes = $crud_cli->ListarCliente();
?>

<div class="card shadow-sm col-md-12">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5>Formulario de Registro de Pedido</h5>
    </div>
    <div class="card-body">
        <form action="../../controller/ctr_pedido.php" method="POST" id="form_reg_pedido_modal">
            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="txt_cod_ped" class="form-label">Código:</label>
                        <input type="text" id="txt_cod_ped" name="txt_cod_ped" class="form-control" maxlength="6" required>
                    </div>
                    <div class="mb-3">
                        <label for="sel_cliente" class="form-label">Cliente:</label>
                        <select id="sel_cliente" name="sel_cliente" class="form-control" required>
                            <option value="">Seleccione un cliente</option>
                            <?php foreach ($clientes as $cli): ?>
                                <option value="<?= $cli->codigo_cliente ?>">
                                    <?= $cli->nombre . ' ' . $cli->apellido ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="txt_fecha_ped" class="form-label">Fecha:</label>
                        <input type="datetime-local" id="txt_fecha_ped" name="txt_fecha_ped" 
                               class="form-control" required>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="sel_estado" class="form-label">Estado:</label>
                        <select id="sel_estado" name="sel_estado" class="form-control" required>
                            <option value="PENDIENTE">PENDIENTE</option>
                            <option value="ENVIADO">ENVIADO</option>
                            <option value="ENTREGADO">ENTREGADO</option>
                            <option value="CANCELADO">CANCELADO</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="sel_metodo_pago" class="form-label">Método de Pago:</label>
                        <select id="sel_metodo_pago" name="sel_metodo_pago" class="form-control" required>
                            <option value="EFECTIVO">EFECTIVO</option>
                            <option value="TARJETA">TARJETA</option>
                            <option value="TRANSFERENCIA">TRANSFERENCIA</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="txt_total" class="form-label">Total:</label>
                        <input type="number" step="0.01" id="txt_total" name="txt_total" 
                               class="form-control" required>
                    </div>
                </div>
            </div>
            <hr>
            <div class="text-end">
                <button type="submit" name="btn_registrar_pedido" class="btn btn-primary">
                    <i class="fas fa-save"></i> Registrar Pedido
                </button>
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                    <i class="fas fa-arrow-left"></i> Cerrar
                </button>
            </div>
        </form>
    </div>
</div>