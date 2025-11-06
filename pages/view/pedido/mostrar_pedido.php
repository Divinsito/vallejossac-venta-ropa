<?php
include("../../template/loadclase.php");

$cod_ped = $_GET['codped'] ?? null;
$pedido = null;

if ($cod_ped) {
    try {
        $crud_ped = new CRUDPedido();
        $pedido = $crud_ped->MostrarPedidoPorCodigo($cod_ped);
    } catch (Exception $e) {
        echo '<div class="alert alert-danger">Error: ' . $e->getMessage() . '</div>';
        exit;
    }
}
?>

<?php if ($pedido): ?>
    <div class="row">
        <div class="col-md-6">
            <p><strong>Código:</strong> <?= $pedido->codigo_pedido ?></p>
            <p><strong>Cliente:</strong> <?= $pedido->nombre_cliente ?></p>
            <p><strong>Fecha:</strong> <?= $pedido->fecha_pedido ?></p>
        </div>
        <div class="col-md-6">
            <p><strong>Estado:</strong> <?= $pedido->estado ?></p>
            <p><strong>Método Pago:</strong> <?= $pedido->metodo_pago ?></p>
            <p><strong>Total:</strong> S/ <?= number_format($pedido->total, 2) ?></p>
        </div>
    </div>
<?php else: ?>
    <div class="alert alert-warning">
        No se encontró el pedido con código: <?= $cod_ped ?>
    </div>
<?php endif; ?>