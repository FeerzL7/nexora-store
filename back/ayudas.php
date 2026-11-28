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

// Monto a partir del cual el envío es gratis. Lo usan la barra superior,
// la ficha y el carrito, así que se cambia en un solo lugar.
if (!defined('ENVIO_GRATIS')) { define('ENVIO_GRATIS', 999); }

// Fechas de entrega en la hora de la tienda (Coahuila), no la del servidor.
date_default_timezone_set('America/Monterrey');

if (!function_exists('dinero')) {
    function dinero($monto)
    {
        return PRECIO . number_format((float) $monto, 2, '.', ',');
    }
}

if (!function_exists('calificacion')) {
    /**
     * Calificación de muestra de un producto: [promedio, número de reseñas].
     * shortcut: valores ficticios derivados del id para la demo de la materia;
     * sustituir por una tabla de reseñas reales antes de vender de verdad.
     */
    function calificacion($id)
    {
        $id = (int) $id;
        return [4.5 + (($id * 7) % 5) / 10, 18 + ($id * 37) % 140];
    }
}

if (!function_exists('estrellas')) {
    /** Cinco estrellas de Boxicons con medias estrellas. Decorativas: el número va aparte. */
    function estrellas($valor)
    {
        $html = '<span class="estrellas" aria-hidden="true">';
        for ($i = 1; $i <= 5; $i++) {
            $clase = $valor >= $i ? 'bxs-star' : ($valor >= $i - .5 ? 'bxs-star-half' : 'bx-star');
            $html .= '<i class="bx ' . $clase . '"></i>';
        }
        return $html . '</span>';
    }
}

if (!function_exists('esMasVendido')) {
    /** shortcut: lista fija para la demo; con pedidos reales saldría de las ventas. */
    function esMasVendido($id)
    {
        return in_array((int) $id, [1, 4, 10], true);
    }
}

if (!function_exists('fechaEntrega')) {
    /** Rango de entrega de 3 a 5 días hábiles a partir de hoy, en español: "lun 30 nov". */
    function fechaEntrega()
    {
        $dias  = ['dom', 'lun', 'mar', 'mié', 'jue', 'vie', 'sáb'];
        $meses = ['ene', 'feb', 'mar', 'abr', 'may', 'jun', 'jul', 'ago', 'sep', 'oct', 'nov', 'dic'];
        $texto = function ($habiles) use ($dias, $meses) {
            $t = strtotime('+' . $habiles . ' weekdays');
            return $dias[date('w', $t)] . ' ' . date('j', $t) . ' ' . $meses[date('n', $t) - 1];
        };
        return [$texto(3), $texto(5)];
    }
}
