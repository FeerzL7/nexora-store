<?php
/**
 * Funciones de apoyo para las plantillas.
 *
 * Se declaran aquí, y no solo en config/config.php, porque las plantillas
 * dependen de ellas: si un archivo de configuración se queda sin actualizar,
 * la página moría a media cabecera con "undefined function" y el navegador
 * mostraba una pantalla en blanco. Con esta copia protegida por
 * function_exists, el sitio sigue funcionando pase lo que pase.
 */

if (!function_exists('e')) {
    /** Escapa texto antes de imprimirlo en HTML. */
    function e($texto)
    {
        return htmlspecialchars((string) $texto, ENT_QUOTES, 'UTF-8');
    }
}

if (!function_exists('recurso')) {
    /**
     * Añade la fecha del archivo como parámetro de versión para que el
     * navegador no sirva una copia vieja del CSS, el JS o las imágenes.
     */
    function recurso($ruta)
    {
        $disco = dirname(__DIR__) . '/' . ltrim($ruta, '/');
        $fecha = @filemtime($disco);
        return $ruta . ($fecha ? '?v=' . $fecha : '');
    }
}

if (!function_exists('recorta')) {
    /** Recorta un texto sin partir caracteres acentuados. */
    function recorta($texto, $largo)
    {
        $texto = (string) $texto;
        if (function_exists('mb_substr')) {
            return mb_substr($texto, 0, $largo, 'UTF-8');
        }
        return preg_replace('/[\x80-\xBF]+$|[\xC0-\xFF]$/', '', substr($texto, 0, $largo));
    }
}

if (!defined('PRECIO'))  { define('PRECIO', '$'); }
if (!defined('MONEDA'))  { define('MONEDA', 'MXN'); }

// Reglas de envío y descuentos de la política de precios (Unidad 2, reglas 4, 5 y 8).
// El sitio, la ficha y el carrito las leen de aquí: se cambian en un solo lugar.
if (!defined('ENVIO_GRATIS'))    { define('ENVIO_GRATIS', 900); }   // envío gratis desde $900
if (!defined('COSTO_ENVIO'))     { define('COSTO_ENVIO', 99); }     // tarifa fija por debajo de $900
if (!defined('PIEZAS_VOLUMEN'))  { define('PIEZAS_VOLUMEN', 3); }   // 10 % desde tres piezas
if (!defined('DESC_VOLUMEN'))    { define('DESC_VOLUMEN', 10); }

// Fechas de entrega en la hora de la tienda (Coahuila), no la del servidor.
date_default_timezone_set('America/Monterrey');

if (!function_exists('dinero')) {
    function dinero($monto)
    {
        return PRECIO . number_format((float) $monto, 2, '.', ',');
    }
}

if (!function_exists('fechaEntrega')) {
    /** Rango de entrega prometido en el plan: de 3 a 7 días hábiles. Devuelve ["lun 7 dic", "jue 10 dic"]. */
    function fechaEntrega()
    {
        $dias  = ['dom', 'lun', 'mar', 'mié', 'jue', 'vie', 'sáb'];
        $meses = ['ene', 'feb', 'mar', 'abr', 'may', 'jun', 'jul', 'ago', 'sep', 'oct', 'nov', 'dic'];
        $texto = function ($habiles) use ($dias, $meses) {
            $t = strtotime('+' . $habiles . ' weekdays');
            return $dias[date('w', $t)] . ' ' . date('j', $t) . ' ' . $meses[date('n', $t) - 1];
        };
        return [$texto(3), $texto(7)];
    }
}
