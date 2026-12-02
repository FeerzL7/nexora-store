<?php
/**
 * Cliente mínimo de la API de Stripe con curl: NEXORA solo crea sesiones de
 * pago, crea el cupón del descuento por volumen y consulta si se pagó. Para
 * eso no hace falta subir la librería oficial a InfinityFree.
 */
require_once __DIR__ . '/../config/stripe.php';

/** Llama a la API de Stripe y devuelve la respuesta como arreglo; lanza RuntimeException si falla. */
function stripeApi($metodo, $ruta, array $datos = [])
{
    $url = 'https://api.stripe.com/v1/' . $ruta;
    if ($metodo === 'GET' && $datos) {
        $url .= '?' . http_build_query($datos);
    }

    $ch = curl_init($url);
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_TIMEOUT        => 20,
        CURLOPT_HTTPHEADER     => ['Authorization: Bearer ' . STRIPE_SECRETA],
    ]);
    // XAMPP no trae configurado el certificado raíz para curl; Apache sí incluye uno.
    // (La verificación SSL nunca se desactiva: solo se le indica dónde está el certificado.)
    $ca = 'C:/xampp/apache/bin/curl-ca-bundle.crt';
    if (!ini_get('curl.cainfo') && is_file($ca)) {
        curl_setopt($ch, CURLOPT_CAINFO, $ca);
    }
    if ($metodo === 'POST') {
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($datos));
    }

    $cuerpo = curl_exec($ch);
    $estado = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $error  = curl_error($ch);
    curl_close($ch);

    $json = json_decode((string) $cuerpo, true);
    if ($cuerpo === false || $estado >= 400 || !is_array($json)) {
        throw new RuntimeException('Stripe ' . $ruta . ': ' . ($json['error']['message'] ?? ($error ?: 'HTTP ' . $estado)));
    }
    return $json;
}

/** Dirección base de la tienda (local o en InfinityFree) para las URL de regreso de Stripe. */
function urlTienda()
{
    $https = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
          || ($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https';
    $ruta  = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'])), '/');
    return ($https ? 'https' : 'http') . '://' . $_SERVER['HTTP_HOST'] . $ruta;
}
