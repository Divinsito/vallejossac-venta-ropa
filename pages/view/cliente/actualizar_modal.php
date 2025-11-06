<?php
$route = "../../../";
include("../../template/loadclase.php");

$cod_cli = $_GET['codcli'] ?? null;
$cliente = null;

if ($cod_cli) {
    $crud_cli = new CRUDCliente();
    $cliente = $crud_cli->MostrarClientePorCodigo($cod_cli);
}
?>

<?php if ($cliente): ?>
    <form action="../../controller/ctr_cliente.php" method="POST" id="form_actualizar_cliente">
        <input type="hidden" name="txt_cod_cli" value="<?= $cliente->codigo_cliente ?>">
        <div class="row">
            <div class="col-md-6">
                <div class="mb-3">
                    <label for="txt_nombre" class="form-label">Nombre:</label>
                    <input type="text" id="txt_nombre" name="txt_nombre" class="form-control" value="<?= $cliente->nombre ?>" required>
                </div>
                <div class="mb-3">
                    <label for="txt_apellido" class="form-label">Apellido:</label>
                    <input type="text" id="txt_apellido" name="txt_apellido" class="form-control" value="<?= $cliente->apellido ?>" required>
                </div>
                <div class="mb-3">
                    <label for="txt_dni" class="form-label">DNI:</label>
                    <input type="text" id="txt_dni" name="txt_dni" class="form-control" value="<?= $cliente->dni ?>">
                </div>
            </div>
            <div class="col-md-6">
                <div class="mb-3">
                    <label for="txt_email" class="form-label">Email:</label>
                    <input type="email" id="txt_email" name="txt_email" class="form-control" value="<?= $cliente->email ?>">
                </div>
                <div class="mb-3">
                    <label for="txt_telefono" class="form-label">Teléfono:</label>
                    <input type="text" id="txt_telefono" name="txt_telefono" class="form-control" value="<?= $cliente->telefono ?>">
                </div>
                <div class="mb-3">
                    <label for="txt_direccion" class="form-label">Dirección:</label>
                    <textarea id="txt_direccion" name="txt_direccion" class="form-control" rows="2"><?= $cliente->direccion ?></textarea>
                </div>
            </div>
        </div>
        <div class="text-end">
            <button type="submit" name="btn_actualizar_cliente" class="btn btn-primary">
                <i class="fas fa-save"></i> Actualizar Información
            </button>
        </div>
    </form>
<?php else: ?>
    <div class="alert alert-danger">No se encontró el cliente con código <?= htmlspecialchars($cod_cli) ?>.</div>
<?php endif; ?>