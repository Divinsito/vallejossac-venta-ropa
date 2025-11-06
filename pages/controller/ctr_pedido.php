<?php
include "../template/loadclase.php";

$crudpedido = new CRUDPedido();

// Registro de pedido
if (isset($_POST["btn_registrar_pedido"])) {
    $pedido = new Pedido();
    
    $pedido->setCodigoPedido($_POST["txt_cod_ped"]);
    $pedido->setCodigoCliente($_POST["sel_cliente"]); // Changed from txt_cod_cli to sel_cliente
    $pedido->setFechaPedido($_POST["txt_fecha_ped"]);
    $pedido->setEstado($_POST["sel_estado"]);
    $pedido->setMetodoPago($_POST["sel_metodo_pago"]);
    $pedido->setTotal($_POST["txt_total"]);
    
    $crudpedido->RegistrarPedido($pedido);
    
    header("Location: ../view/pedido/listar.php");
    exit();
}

// Actualización de pedido
if (isset($_POST["btn_actualizar_pedido"])) {
    $pedido = new Pedido();
    
    $pedido->setCodigoPedido($_POST["txt_cod_ped"]);
    $pedido->setCodigoCliente($_POST["sel_cliente"]);
    $pedido->setFechaPedido($_POST["txt_fecha_ped"]);
    $pedido->setEstado($_POST["sel_estado"]);
    $pedido->setMetodoPago($_POST["sel_metodo_pago"]);
    $pedido->setTotal($_POST["txt_total"]);
    
    $crudpedido->ActualizarPedido($pedido);
    
    header("Location: ../view/pedido/listar.php");
    exit();
}

// Borrado de pedido
if (isset($_GET["codped"])) {
    $cod_ped = $_GET["codped"];
    
    $crudpedido->BorrarPedido($cod_ped);
    
    header("Location: ../view/pedido/listar.php");
    exit();
}

// Consulta por código
if (isset($_POST["codped"])) {
    $codped = $_POST["codped"];
    $crudpedido->ConsultarPedidoPorCodigo($codped);
    exit();
}

// Filtrar pedido
if (isset($_POST["valor"])) {
    $valor = $_POST["valor"];
    $crudpedido->filtrarPedido($valor);
    exit();
}
