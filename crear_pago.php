<?php
/**
 * Crea la sesión de pago de Stripe Checkout con el carrito actual y manda al
 * cliente a la página segura de Stripe. Los importes se recalculan aquí con
 * las mismas funciones del carrito: nunca se confía en un precio del navegador.
 */
require 'config/config.php';
require 'config/basededatos.php';
require 'back/carritoLista.php';
require 'back/stripe.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_SESSION['user_cliente'])) {
    header('Location: carrito.php');
    exit;
}

$con     = (new Database())->conectar();
$lista   = obtenerCarrito($con);
$resumen = resumenCarrito($lista);
if (!$lista) {
    header('Location: carrito.php');
    exit;
}

// Stripe trabaja en centavos: $179.00 = 17900.
$centavos = fn($pesos) => (int) round($pesos * 100);

$partidas = [];
foreach ($lista as $p) {
    $partidas[] = [
        'price_data' => [
            'currency'     => 'mxn',
            'unit_amount'  => $centavos($p['precio_final']),
            'product_data' => ['name' => $p['nombre'] . ($p['color'] ? ' (' . $p['color'] . ')' : '')],
        ],
        'quantity' => (int) $p['cantidad'],
    ];
}

$base   = urlTienda();
$sesion = [
    'mode'                 => 'payment',
    'allowed_payment_method_types' => ['card'],   // API 2026-09-30: antes payment_method_types
    'line_items'           => $partidas,
    'locale'               => 'es-419',
    'shipping_options'     => [[
        'shipping_rate_data' => [
            'display_name' => 'Estafeta terrestre (3 a 7 días hábiles)',
            'type'         => 'fixed_amount',
            'fixed_amount' => ['amount' => $centavos($resumen['envio']), 'currency' => 'mxn'],
        ],
    ]],
    'shipping_address_collection' => ['allowed_countries' => ['MX']],
    'phone_number_collection'     => ['enabled' => 'true'],
    'metadata'    => ['id_cliente' => (string) $_SESSION['user_cliente']],
    'success_url' => $base . '/pago_exitoso.php?sesion={CHECKOUT_SESSION_ID}',
    'cancel_url'  => $base . '/realizarpago.php',
];

try {
    // 10 % por volumen: cupón de un solo uso. Descuenta los productos y no el envío,
    // igual que resumenCarrito(), así que el total coincide con el que vio el cliente.
    if ($resumen['descuento'] > 0) {
        $cupon = stripeApi('POST', 'coupons', [
            'percent_off' => DESC_VOLUMEN,
            'duration'    => 'once',
            'name'        => DESC_VOLUMEN . ' % por ' . PIEZAS_VOLUMEN . ' piezas o más',
        ]);
        $sesion['discounts'] = [['coupon' => $cupon['id']]];
    }
    $checkout = stripeApi('POST', 'checkout/sessions', $sesion);
} catch (RuntimeException $e) {
    error_log($e->getMessage());
    header('Location: realizarpago.php?error=pago');
    exit;
}

header('Location: ' . $checkout['url'], true, 303);
