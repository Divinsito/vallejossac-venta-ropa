<?php
include "../template/loadclase.php";

$crudcliente = new CRUDCliente();

// Registro de cliente
if (isset($_POST["btn_registrar_cliente"])) {

    $cliente = new Cliente();

    $cliente->setCodigoCliente($_POST["txt_cod_cli"]);
    $cliente->setNombre($_POST["txt_nombre"]);
    $cliente->setApellido($_POST["txt_apellido"]);
    $cliente->setDni($_POST["txt_dni"]);
    $cliente->setEmail($_POST["txt_email"]);
    $cliente->setTelefono($_POST["txt_telefono"]);
    $cliente->setDireccion($_POST["txt_direccion"]);

    $crudcliente->RegistrarCliente($cliente);

    header("Location: ../view/cliente/listar.php");
    exit();
}

// Actualización de cliente
if (isset($_POST["btn_actualizar_cliente"])) {

    $cliente = new Cliente();

    $cliente->setCodigoCliente($_POST["txt_cod_cli"]);
    $cliente->setNombre($_POST["txt_nombre"]);
    $cliente->setApellido($_POST["txt_apellido"]);
    $cliente->setDni($_POST["txt_dni"]);
    $cliente->setEmail($_POST["txt_email"]);
    $cliente->setTelefono($_POST["txt_telefono"]);
    $cliente->setDireccion($_POST["txt_direccion"]);

    $crudcliente->ActualizarCliente($cliente);

    header("Location: ../view/cliente/listar.php");
    exit();
}

// Borrado de cliente
if (isset($_GET["codcli"])) {
    $cod_cli = $_GET["codcli"];

    $crudcliente->BorrarCliente($cod_cli);

    header("Location: ../view/cliente/listar.php");
    exit();
}

// Consulta por código
if (isset($_POST["codcli"])) {
    $codcli = $_POST["codcli"];
    $crudcliente->ConsultarClientePorCodigo($codcli);
    exit();
}

// Filtrar cliente
if (isset($_POST["valor"])) {
    $valor = $_POST["valor"];
    $crudcliente->filtrarCliente($valor); // esto debe imprimir solo <tr>...</tr>
    exit();
}
