<?php
// Reemplazá con tu Access Token de PRUEBA (TEST-...) desde Tus Integraciones en Mercado Pago Developers
define('MP_ACCESS_TOKEN', 'APP_USR-1349700581972186-121017-ab29199e02b8d105c0861d6a241d6055-3924159878');

/**
 * Crea una preferencia de pago en Mercado Pago Checkout Pro y devuelve el init_point (URL de pago)
 */
function crearPreferenciaMercadoPago($idVenta, $itemsVerificados, $urlBase) {
    $itemsMP = [];
    foreach ($itemsVerificados as $item) {
        $itemsMP[] = [
            "id"          => (string)$item['id_prod'],
            "title"       => $item['nombre'],
            "quantity"    => intval($item['cantidad']),
            "currency_id" => "ARS",
            "unit_price"  => floatval($item['precio'])
        ];
    }

    $payload = [
        "items" => $itemsMP,
        // Vinculamos la preferencia con el ID exacto de nuestra tabla 'ventas'
        "external_reference" => (string)$idVenta,
        "back_urls" => [
            "success" => $urlBase . "/index.php?accion=mp_retorno&status=approved",
            "failure" => $urlBase . "/index.php?accion=mp_retorno&status=failure",
            "pending" => $urlBase . "/index.php?accion=mp_retorno&status=pending"
        ],
        // "auto_return" => "approved", //descomentar al subir la pagina a un servidor
        // URL pública donde Mercado Pago avisará por POST cuando se acredite el pago
        "notification_url" => $urlBase . "/index.php?accion=mp_webhook"
    ];

    $ch = curl_init("https://api.mercadopago.com/checkout/preferences");
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload));
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        "Authorization: Bearer " . MP_ACCESS_TOKEN,
        "Content-Type: application/json"
    ]);

    $respuesta = curl_exec($ch);
    $httpCode  = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    $data = json_decode($respuesta, true);

    if ($httpCode === 201 && !empty($data['init_point'])) {
        return [
            'id'         => $data['id'],
            // En modo prueba podés usar sandbox_init_point o init_point con usuarios de prueba
            'init_point' => $data['init_point']
        ];
    }

    throw new Exception("No se pudo iniciar el pago con Mercado Pago (HTTP {$httpCode}).");
}

/**
 * Consulta los detalles de un pago específico en la API de Mercado Pago
 */
function consultarPagoMercadoPago($paymentId) {
    $ch = curl_init("https://api.mercadopago.com/v1/payments/" . urlencode($paymentId));
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        "Authorization: Bearer " . MP_ACCESS_TOKEN
    ]);

    $respuesta = curl_exec($ch);
    $httpCode  = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    if ($httpCode === 200) {
        return json_decode($respuesta, true);
    }
    return null;
}
