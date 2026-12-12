<?php
require_once __DIR__ . '/../config/config.php';

function crearPreferenciaMercadoPago($idVenta, $itemsVerificados, $clienteEmail) {
    // 1. CONSERVAR ESTE BLOQUE: Convierte los productos al formato de Mercado Pago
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

    // 2. Armar el payload usando URL_BASE y $itemsMP
    $payload = [
        "items" => $itemsMP,
        "payer" => [
            "email" => $clienteEmail
        ],
        "back_urls" => [
            "success" => URL_BASE . "/index.php?accion=mp_retorno",
            "failure" => URL_BASE . "/index.php?accion=mp_retorno",
            "pending" => URL_BASE . "/index.php?accion=mp_retorno"
        ],
        "external_reference" => (string)$idVenta,
        "notification_url"   => URL_BASE . "/index.php?accion=mp_webhook"
    ];

    // 3. Activar auto_return solo cuando MP_AUTO_RETURN sea true en config.php
    if (defined('MP_AUTO_RETURN') && MP_AUTO_RETURN === true) {
        $payload["auto_return"] = "approved";
    }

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
