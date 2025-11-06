<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST, GET, PUT, DELETE");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

include_once '../config/database.php';
include_once '../models/Cliente.php';

$database = new Database();
$db = $database->getConnection();
$cliente = new Cliente($db);

// GET - List all clients
if($_SERVER['REQUEST_METHOD'] === 'GET' && !isset($_GET['codigo'])) {
    $stmt = $cliente->read();
    $num = $stmt->rowCount();
    
    if($num > 0) {
        $clientes_arr = array();
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)){
            extract($row);
            $clientes_arr[] = $row;
        }
        http_response_code(200);
        echo json_encode($clientes_arr);
    } else {
        http_response_code(404);
        echo json_encode(array("message" => "No se encontraron clientes."));
    }
}

// GET - Get single client
if($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['codigo'])) {
    $cliente->codigo_cliente = $_GET['codigo'];
    $stmt = $cliente->readOne();
    
    if($stmt->rowCount() > 0) {
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        http_response_code(200);
        echo json_encode($row);
    } else {
        http_response_code(404);
        echo json_encode(array("message" => "Cliente no encontrado."));
    }
}

// POST - Create client
if($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = json_decode(file_get_contents("php://input"));
    
    if(!empty($data->codigo_cliente)) {
        $cliente->codigo_cliente = $data->codigo_cliente;
        $cliente->nombre = $data->nombre;
        $cliente->apellido = $data->apellido;
        $cliente->dni = $data->dni;
        $cliente->email = $data->email;
        $cliente->telefono = $data->telefono;
        $cliente->direccion = $data->direccion;
        
        if($cliente->create()) {
            http_response_code(201);
            echo json_encode(array("message" => "Cliente creado correctamente."));
        } else {
            http_response_code(503);
            echo json_encode(array("message" => "No se pudo crear el cliente."));
        }
    } else {
        http_response_code(400);
        echo json_encode(array("message" => "Datos incompletos."));
    }
}

// PUT - Update client
if($_SERVER['REQUEST_METHOD'] === 'PUT') {
    $data = json_decode(file_get_contents("php://input"));
    
    if(!empty($data->codigo_cliente)) {
        $cliente->codigo_cliente = $data->codigo_cliente;
        $cliente->nombre = $data->nombre;
        $cliente->apellido = $data->apellido;
        $cliente->dni = $data->dni;
        $cliente->email = $data->email;
        $cliente->telefono = $data->telefono;
        $cliente->direccion = $data->direccion;
        
        if($cliente->update()) {
            http_response_code(200);
            echo json_encode(array("message" => "Cliente actualizado."));
        } else {
            http_response_code(503);
            echo json_encode(array("message" => "No se pudo actualizar el cliente."));
        }
    } else {
        http_response_code(400);
        echo json_encode(array("message" => "Datos incompletos."));
    }
}

// DELETE - Delete client
if($_SERVER['REQUEST_METHOD'] === 'DELETE') {
    $data = json_decode(file_get_contents("php://input"));
    
    if(!empty($data->codigo_cliente)) {
        $cliente->codigo_cliente = $data->codigo_cliente;
        
        if($cliente->delete()) {
            http_response_code(200);
            echo json_encode(array("message" => "Cliente eliminado."));
        } else {
            http_response_code(503);
            echo json_encode(array("message" => "No se pudo eliminar el cliente."));
        }
    } else {
        http_response_code(400);
        echo json_encode(array("message" => "Datos incompletos."));
    }
}