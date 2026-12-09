<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require_once __DIR__ . '/../PHPMailer/src/Exception.php';
require_once __DIR__ . '/../PHPMailer/src/PHPMailer.php';
require_once __DIR__ . '/../PHPMailer/src/SMTP.php';

function enviarCorreoRecuperacion($destinatarioEmail, $nombreUsuario, $enlaceRecuperacion) {
    $mail = new PHPMailer(true);

    try {
        // Configuración del servidor SMTP (ejemplo con Gmail)
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = 'numeros39utopiaelrelampago@gmail.com';
        $mail->Password   = 'eshlibgufsvtwzms';
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = 587;
        $mail->CharSet    = 'UTF-8';

        // Remitente y destinatario
        $mail->setFrom('numeros39utopiaelrelampago@gmail.com', 'Store of Ragnarok');
        $mail->addAddress($destinatarioEmail, $nombreUsuario);

        // Contenido del mail
        $mail->isHTML(true);
        $mail->Subject = 'Recuperación de contraseña - Store of Ragnarok';
        $mail->Body    = "
            <h3>Hola, " . htmlspecialchars($nombreUsuario) . "</h3>
            <p>Recibimos una solicitud para restablecer tu contraseña.</p>
            <p>Hacé clic en el siguiente enlace (válido por 1 hora):</p>
            <p><a href='" . htmlspecialchars($enlaceRecuperacion) . "'>Restablecer mi contraseña</a></p>
            <p>Si no solicitaste este cambio, ignorá este correo.</p>
        ";

        $mail->send();
        return true;
    } catch (Exception $e) {
        return false;
    }
}
