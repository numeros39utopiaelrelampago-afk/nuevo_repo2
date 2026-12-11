<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require_once __DIR__ . '/../PHPMailer/src/Exception.php';
require_once __DIR__ . '/../PHPMailer/src/PHPMailer.php';
require_once __DIR__ . '/../PHPMailer/src/SMTP.php';

define('SMTP_HOST', 'smtp.gmail.com');
define('SMTP_PORT', 587);
define('SMTP_USER', 'numeros39utopiaelrelampago@gmail.com');
define('SMTP_PASS', 'eshlibgufsvtwzms');
define('SMTP_FROM_NAME', 'Store of Ragnarok');

function crearInstanciaMailer() {
    $mail = new PHPMailer(true);
    $mail->isSMTP();
    $mail->Host       = SMTP_HOST;
    $mail->SMTPAuth   = true;
    $mail->Username   = SMTP_USER;
    $mail->Password   = SMTP_PASS;
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    $mail->Port       = SMTP_PORT;
    $mail->CharSet    = 'UTF-8';
    $mail->setFrom(SMTP_USER, SMTP_FROM_NAME);

    return $mail;
}

function enviarCorreoRecuperacion($destinatarioEmail, $nombreUsuario, $enlaceRecuperacion) {
    try {
        $mail = crearInstanciaMailer();
        $mail->addAddress($destinatarioEmail, $nombreUsuario);

        $mail->isHTML(true);
        $mail->Subject = 'Recuperación de contraseña - ' . SMTP_FROM_NAME;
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
        error_log("Error enviando correo de recuperación a {$destinatarioEmail}: " . $e->getMessage());
        return false;
    }
}

function enviarCorreoTransaccional($destinatarioEmail, $destinatarioNombre, $asunto, $cuerpoHtml) {
    try {
        $mail = crearInstanciaMailer();
        $mail->addAddress($destinatarioEmail, $destinatarioNombre);

        $mail->isHTML(true);
        $mail->Subject = $asunto;
        $mail->Body    = $cuerpoHtml;

        $mail->send();
        return true;
    } catch (Exception $e) {
        error_log("Error enviando correo a {$destinatarioEmail}: " . $e->getMessage());
        return false;
    }
}