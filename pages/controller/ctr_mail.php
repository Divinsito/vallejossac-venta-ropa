<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require '../../vendor/autoload.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = $_POST['nombre'] ?? '';
    $email = $_POST['email'] ?? '';
    $asunto = $_POST['asunto'] ?? '';
    $mensaje = $_POST['mensaje'] ?? '';

    if(empty($nombre) || empty($email) || empty($asunto) || empty($mensaje)){
        echo json_encode(['status' => 'error', 'message' => 'Todos los campos son obligatorios.']);
        exit;
    }

    try {
        $config = require_once '../../config/mail.php';

        $mail = new PHPMailer(true);
        $mail->isSMTP();
        $mail->Host       = $config['host'];
        $mail->SMTPAuth   = true;
        $mail->Username   = $config['username'];
        $mail->Password   = $config['password'];
        $mail->Port       = $config['port'];
        $mail->SMTPSecure = $config['encryption'];

        $mail->setFrom($email, $nombre);
        $mail->addAddress($config['username']);

        $mail->isHTML(true);
        $mail->Subject = $asunto;
        $mail->Body = "
            <h1>Nuevo mensaje de contacto</h1>
            <p><strong>Nombre:</strong> {$nombre}</p>
            <p><strong>Email:</strong> {$email}</p>
            <p><strong>Mensaje:</strong></p>
            <p>{$mensaje}</p>
        ";

        $mail->send();

        echo json_encode(['status' => 'success', 'message' => 'Mensaje enviado correctamente.']);
        exit;

    } catch (Exception $e) {
        echo json_encode(['status' => 'error', 'message' => "Error al enviar el mensaje: {$mail->ErrorInfo}"]);
        exit;
    }
} else {
    echo json_encode(['status' => 'error', 'message' => 'Solicitud no válida.']);
    exit;
}
