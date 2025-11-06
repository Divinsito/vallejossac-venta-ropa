<?php
include "../template/loadclase.php";

$crudproducto = new CRUDProducto();
/*
if (isset($_POST["btn_registar_prod"])) {

    $producto = new Producto();

    $producto->setCodigoProducto($_POST["txt_cod_prod"]);
    $producto->setProducto($_POST["txt_prod"]);
    $producto->setStock($_POST["txt_stk"]);
    $producto->setCosto($_POST["txt_cst"]);
    $producto->setGanancia($_POST["txt_gnc"] / 100);
    $producto->setProductoCodigoMarca($_POST["cbo_cod_mar"]);
    $producto->setProductoCodigoCategoria($_POST["cbo_cod_cat"]);

    $crudproducto->RegistrarProducto($producto);
    
    header("location: ../view/producto/listar.php");
    
    exit(); 
}
?>
*