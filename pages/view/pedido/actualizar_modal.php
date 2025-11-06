<?php
$route = "../../../";
include("../../template/loadclase.php");

$cod_ped = $_GET['codped'] ?? null;
$pedido = null;

if ($cod_ped) {
    $crud_ped = new CRUDPedido();
    $pedido = $crud_ped->MostrarPedidoPorCodigo($cod_ped);
}
?>

<?php if ($pedido): ?>
    <form action="../../controller/ctr_pedido.php" method="POST" id="form_actualizar_pedido">
        <input type="hidden" name="txt_cod_ped" value="<?= $pedido->codigo_pedido ?>">
        <div class="row">
            <div class="col-md-6">
                <div class="mb-3">
                    <label for="sel_cliente" class="form-label">Cliente:</label>
                    <select id="sel_cliente" name="sel_cliente" class="form-control" required>
                        <?php 
                        $crud_cli = new CRUDCliente();
                        $clientes = $crud_cli->ListarCliente();
                        foreach ($clientes as $cli): 
                        ?>
                            <option value="<?= $cli->codigo_cliente ?>" 
                                <?= ($cli->codigo_cliente == $pedido->codigo_cliente) ? 'selected' : '' ?>>
                                <?= $cli->nombre . ' ' . $cli->apellido ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="mb-3">
                    <label for="txt_fecha_ped" class="form-label">Fecha:</label>
                    <input type="datetime-local" id="txt_fecha_ped" name="txt_fecha_ped" 
                           class="form-control" value="<?= date('Y-m-d\TH:i', strtotime($pedido->fecha_pedido)) ?>" required>
                </div>
                <div class="mb-3">
                    <label for="sel_estado" class="form-label">Estado:</label>
                    <select id="sel_estado" name="sel_estado" class="form-control" required>
                        <option value="PENDIENTE" <?= ($pedido->estado == 'PENDIENTE') ? 'selected' : '' ?>>PENDIENTE</option>
                        <option value="ENVIADO" <?= ($pedido->estado == 'ENVIADO') ? 'selected' : '' ?>>ENVIADO</option>
                        <option value="ENTREGADO" <?= ($pedido->estado == 'ENTREGADO') ? 'selected' : '' ?>>ENTREGADO</option>
                        <option value="CANCELADO" <?= ($pedido->estado == 'CANCELADO') ? 'selected' : '' ?>>CANCELADO</option>
                    </select>
                </div>
            </div>
            <div class="col-md-6">
                <div class="mb-3">
                    <label for="sel_metodo_pago" class="form-label">Método de Pago:</label>
                    <select id="sel_metodo_pago" name="sel_metodo_pago" class="form-control" required>
                        <option value="EFECTIVO" <?= ($pedido->metodo_pago == 'EFECTIVO') ? 'selected' : '' ?>>EFECTIVO</option>
                        <option value="TARJETA" <?= ($pedido->metodo_pago == 'TARJETA') ? 'selected' : '' ?>>TARJETA</option>
                        <option value="TRANSFERENCIA" <?= ($pedido->metodo_pago == 'TRANSFERENCIA') ? 'selected' : '' ?>>TRANSFERENCIA</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label for="txt_total" class="form-label">Total:</label>
                    <input type="number" step="0.01" id="txt_total" name="txt_total" 
                           class="form-control" value="<?= $pedido->total ?>" required>
                </div>
            </div>
        </div>
        <div class="text-end">
            <button type="submit" name="btn_actualizar_pedido" class="btn btn-primary">
                <i class="fas fa-save"></i> Actualizar Pedido
            </button>
        </div>
    </form>
<?php else: ?>
    <div class="alert alert-danger">No se encontró el pedido con código <?= htmlspecialchars($cod_ped) ?>.</div>
<?php endif; ?>