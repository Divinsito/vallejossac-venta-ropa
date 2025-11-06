<?php
include("../../template/loadclase.php");

$cod_cli = $_GET["codcli"] ?? null;
$cliente = null;

if ($cod_cli) {
    $crud_cli = new CRUDCliente();
    $cliente = $crud_cli->MostrarClientePorCodigo($cod_cli);
}
?>

<?php if ($cliente): ?>
    <div class="row">
        <!-- Columna Izquierda -->
        <div class="col-md-6">
            <p><strong>Código:</strong> <?= $cliente->codigo_cliente ?></p>
            <p><strong>Nombre:</strong> <?= $cliente->nombre ?></p>
            <p><strong>Apellido:</strong> <?= $cliente->apellido ?></p>
            <p><strong>DNI:</strong> <?= $cliente->dni ?></p>
        </div>
        <!-- Columna Derecha -->
        <div class="col-md-6">
            <p><strong>Email:</strong> <?= $cliente->email ?></p>
            <p><strong>Teléfono:</strong> <?= $cliente->telefono ?></p>
            <p><strong>Dirección:</strong> <?= $cliente->direccion ?></p>
            <p><strong>Fecha de Registro:</strong> <?= $cliente->fecha_registro ?></p>
        </div>
    </div>
<?php else: ?>
    <div class="alert alert-danger">
        No se encontró el cliente con el código <strong><?= $cod_cli ?></strong>.
    </div>
<?php endif; ?>