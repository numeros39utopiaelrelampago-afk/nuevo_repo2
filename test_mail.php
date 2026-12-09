<?php
require_once __DIR__ . '/includes/mailer.php';

if (class_exists('PHPMailer\PHPMailer\PHPMailer')) {
    echo "PHPMailer cargado correctamente.";
} else {
    echo "No se encontró la clase PHPMailer.";
}
