<?php
/**
 * Funciones compartidas del carrito.
 * carrito.php y realizarpago.php usan estas mismas funciones para que
 * los importes que ve el cliente sean siempre identicos en las dos pantallas.
 */

require_once __DIR__ . '/ayudas.php';

/**
 * Token del enlace de un producto: hash_hmac del id con la KEY_TOKEN de
 * config/config.php. La ficha lo exige, así que cambiar el id a mano en la
 * dirección no abre otro producto.
 */
function tokenProducto($id)
{
    return hash_hmac('sha1', (string) (int) $id, KEY_TOKEN);
}

/** Enlace a la ficha de un producto, con su token. */
function enlaceProducto($id)
{
    return 'detalles.php?id=' . (int) $id . '&token=' . tokenProducto($id);
}

/** Precio con el descuento del producto ya aplicado. */
function precioFinal($precio, $descuento)
{
    return round($precio - ($precio * $descuento / 100), 2);
}

/**
 * Devuelve las lineas del carrito validadas contra la base de datos.
 * Cada linea trae: id, nombre, precio, descuento, precio_final, cantidad, subtotal.
 */
function obtenerCarrito($con)
{
    $lista = [];

    if (empty($_SESSION['carrito']['productos'])) {
        return $lista;
    }

    $sql = $con->prepare(
        "SELECT id, nombre, precio, descuento FROM productos WHERE id = ? AND activo = 1 LIMIT 1"
    );

    foreach ($_SESSION['carrito']['productos'] as $id => $cantidad) {
        $sql->execute([$id]);
        $row = $sql->fetch(PDO::FETCH_ASSOC);

        // El producto se dio de baja o ya no existe: se retira del carrito.
        if (!$row) {
            unset($_SESSION['carrito']['productos'][$id], $_SESSION['carrito']['colores'][$id]);
            continue;
        }

        $cantidad = max(1, min(10, (int) $cantidad));
        $_SESSION['carrito']['productos'][$id] = $cantidad;

        $row['precio_final'] = precioFinal($row['precio'], $row['descuento']);
        $row['color']        = $_SESSION['carrito']['colores'][$id] ?? null;
        $row['cantidad']     = $cantidad;
        $row['subtotal']     = $row['precio_final'] * $cantidad;

        $lista[] = $row;
    }

    return $lista;
}

/** Suma de todos los subtotales. */
function totalCarrito(array $lista)
{
    $total = 0;
    foreach ($lista as $linea) {
        $total += $linea['subtotal'];
    }
    return $total;
}

/**
 * Desglose del pedido según la política de precios:
 * 10 % por volumen desde tres piezas (los descuentos no se acumulan) y
 * envío gratis cuando los productos suman $900 o más antes del descuento, que
 * es como lo lee el cliente; abajo de eso, tarifa fija.
 */
function resumenCarrito(array $lista)
{
    $piezas    = array_sum(array_column($lista, 'cantidad'));
    $subtotal  = totalCarrito($lista);
    $descuento = $piezas >= PIEZAS_VOLUMEN ? round($subtotal * DESC_VOLUMEN / 100, 2) : 0;
    $mercancia = $subtotal - $descuento;
    $envio     = ($subtotal >= ENVIO_GRATIS || !$lista) ? 0 : COSTO_ENVIO;

    return [
        'piezas'      => $piezas,
        'subtotal'    => $subtotal,
        'descuento'   => $descuento,
        'mercancia'   => $mercancia,
        'envio'       => $envio,
        'total'       => $mercancia + $envio,
        'falta_envio' => max(0, ENVIO_GRATIS - $subtotal),
    ];
}

/**
 * Todas las imágenes de un producto, portada primero.
 * Las fotos (.webp, .jpg, .jpeg, .png) de image/productos/<id>/ ganan:
 * principal.* es la portada y las demás (2.jpg, 3.jpg…) son vistas extra.
 * Si no hay fotos se usa la ilustración principal.svg, y si tampoco, la de respaldo.
 * Cada ruta lleva la fecha del archivo como versión para que el navegador no
 * sirva una copia vieja al sustituir una foto.
 */
function imagenesProducto($id, $prefijo = '')
{
    $carpeta = 'image/productos/' . (int) $id . '/';
    $fotos   = [];
    $dibujo  = null;

    foreach (is_dir($prefijo . $carpeta) ? scandir($prefijo . $carpeta) : [] as $archivo) {
        $ext = strtolower(pathinfo($archivo, PATHINFO_EXTENSION));
        if (in_array($ext, ['webp', 'jpg', 'jpeg', 'png'], true) && strpos($archivo, 'opcion-') !== 0) {
            $fotos[] = $archivo;
        } elseif ($archivo === 'principal.svg') {
            $dibujo = $archivo;
        }
    }

    // Portada primero; el resto en orden natural (2, 3, 10…).
    usort($fotos, function ($a, $b) {
        $pa = strpos($a, 'principal.') === 0;
        $pb = strpos($b, 'principal.') === 0;
        return $pa === $pb ? strnatcasecmp($a, $b) : ($pa ? -1 : 1);
    });

    $rutas = array_map(fn($f) => $carpeta . $f, $fotos ?: ($dibujo ? [$dibujo] : []));
    if (!$rutas) {
        $rutas = ['image/no-photo.webp'];
    }

    return array_map(function ($ruta) use ($prefijo) {
        $fecha = @filemtime($prefijo . $ruta);
        return $prefijo . $ruta . ($fecha ? '?v=' . $fecha : '');
    }, $rutas);
}

/**
 * Opciones de color o modelo de un producto, en orden: archivos
 * image/productos/<id>/opcion-<n>-<nombre>.jpg, por ejemplo opcion-2-azul-marino.jpg.
 * El sufijo --ia (opcion-2-rojo--ia.jpg) marca una imagen generada con IA: la
 * ficha lo avisa al cliente, como pide la Tabla 25 del estudio técnico.
 * Devuelve [['nombre' => 'Azul marino', 'imagen' => ruta, 'ia' => false], ...].
 */
function opcionesProducto($id, $prefijo = '')
{
    $carpeta  = 'image/productos/' . (int) $id . '/';
    $opciones = [];

    foreach (is_dir($prefijo . $carpeta) ? scandir($prefijo . $carpeta) : [] as $archivo) {
        if (preg_match('/^opcion-(\d+)-([\p{L}0-9-]+?)(--ia)?\.(jpe?g|png|webp)$/iu', $archivo, $m)) {
            $fecha = @filemtime($prefijo . $carpeta . $archivo);
            $opciones[(int) $m[1]] = [
                'nombre' => mb_strtoupper(mb_substr($m[2], 0, 1)) . mb_strtolower(str_replace('-', ' ', mb_substr($m[2], 1))),
                'imagen' => $prefijo . $carpeta . $archivo . ($fecha ? '?v=' . $fecha : ''),
                'ia'     => !empty($m[3]),
            ];
        }
    }
    ksort($opciones);
    return array_values($opciones);
}

/** Imagen de portada del producto (la primera de su galería). */
function imagenProducto($id, $prefijo = '')
{
    return imagenesProducto($id, $prefijo)[0];
}
