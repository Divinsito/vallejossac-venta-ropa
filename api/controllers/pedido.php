<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST, GET, PUT, DELETE");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

include_once '../config/database.php';
include_once '../models/Pedido.php';

$database = new Database();
$db = $database->getConnection();
$pedido = new Pedido($db);

// GET - Listar todos los pedidos
if($_SERVER['REQUEST_METHOD'] === 'GET' && !isset($_GET['codigo'])) {
    $stmt = $pedido->read();
    $num = $stmt->rowCount();
    
    if($num > 0) {
        $pedidos_arr = array();
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)){
            extract($row);
            $pedidos_arr[] = $row;
        }
        http_response_code(200);
        echo json_encode($pedidos_arr);
    } else {
        http_response_code(404);
        echo json_encode(array("message" => "No se encontraron pedidos."));
    }
}

// GET - Obtener un pedido específico
if($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['codigo'])) {
    $pedido->codigo_pedido = $_GET['codigo'];
    $stmt = $pedido->readOne();
    
    if($stmt->rowCount() > 0) {
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        http_response_code(200);
        echo json_encode($row);
    } else {
        http_response_code(404);
        echo json_encode(array("message" => "Pedido no encontrado."));
    }
}

// POST - Crear pedido
if($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = json_decode(file_get_contents("php://input"));
    
    if(!empty($data->codigo_pedido)) {
        $pedido->codigo_pedido = $data->codigo_pedido;
        $pedido->codigo_cliente = $data->codigo_cliente;
        $pedido->fecha_pedido = $data->fecha_pedido;
        $pedido->estado = $data->estado;
        $pedido->metodo_pago = $data->metodo_pago;
        $pedido->total = $data->total;
        
        if($pedido->create()) {
            http_response_code(201);
            echo json_encode(array("message" => "Pedido creado correctamente."));
        } else {
            http_response_code(503);
            echo json_encode(array("message" => "No se pudo crear el pedido."));
        }
    } else {
        http_response_code(400);
        echo json_encode(array("message" => "Datos incompletos."));
    }
}

// PUT - Actualizar pedido
if($_SERVER['REQUEST_METHOD'] === 'PUT') {
    $data = json_decode(file_get_contents("php://input"));
    
    if(!empty($data->codigo_pedido)) {
        $pedido->codigo_pedido = $data->codigo_pedido;
        $pedido->codigo_cliente = $data->codigo_cliente;
        $pedido->fecha_pedido = $data->fecha_pedido;
        $pedido->estado = $data->estado;
        $pedido->metodo_pago = $data->metodo_pago;
        $pedido->total = $data->total;
        
        if($pedido->update()) {
            http_response_code(200);
            echo json_encode(array("message" => "Pedido actualizado."));
        } else {
            http_response_code(503);
            echo json_encode(array("message" => "No se pudo actualizar el pedido."));
        }
    } else {
        http_response_code(400);
        echo json_encode(array("message" => "Datos incompletos."));
    }
}

// DELETE - Eliminar pedido
if($_SERVER['REQUEST_METHOD'] === 'DELETE') {
    $data = json_decode(file_get_contents("php://input"));
    
    if(!empty($data->codigo_pedido)) {
        $pedido->codigo_pedido = $data->codigo_pedido;
        
        if($pedido->delete()) {
            http_response_code(200);
            echo json_encode(array("message" => "Pedido eliminado."));
        } else {
            http_response_code(503);
            echo json_encode(array("message" => "No se pudo eliminar el pedido."));
        }
    } else {
        http_response_code(400);
        echo json_encode(array("message" => "Datos incompletos."));
    }
}