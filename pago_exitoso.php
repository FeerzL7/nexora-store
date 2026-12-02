<?php
/**
 * Regreso desde Stripe. No basta con que el cliente llegue aquí: se le
 * pregunta a Stripe si la sesión está pagada y es de este cliente antes de
 * guardar el pedido y vaciar el carrito.
 */
require 'config/config.php';
require 'config/basededatos.php';
require 'back/carritoLista.php';
require 'back/stripe.php';

$con = (new Database())->conectar();

$id_sesion = (string) filter_input(INPUT_GET, 'sesion');
$sesion    = null;
if (preg_match('/^cs_(test|live)_[A-Za-z0-9]+$/', $id_sesion)) {
    try {
        $sesion = stripeApi('GET', 'checkout/sessions/' . $id_sesion);
    } catch (RuntimeException $e) {
        error_log($e->getMessage());
    }
}

$pagado = $sesion
    && ($sesion['payment_status'] ?? '') === 'paid'
    && (string) ($sesion['metadata']['id_cliente'] ?? '') === (string) ($_SESSION['user_cliente'] ?? '');

$id_pedido = null;
if ($pagado) {
    $lista   = obtenerCarrito($con);
    $resumen = resumenCarrito($lista);

    // UNIQUE en stripe_sesion: si el cliente recarga esta página, el pedido no se duplica.
    $sql = $con->prepare(
        "INSERT IGNORE INTO pedidos (id_cliente, stripe_sesion, subtotal, descuento, envio, total, fecha)
         VALUES (?, ?, ?, ?, ?, ?, NOW())"
    );
    $sql->execute([$_SESSION['user_cliente'], $id_sesion, $resumen['subtotal'], $resumen['descuento'],
                   $resumen['envio'], $sesion['amount_total'] / 100]);

    if ($sql->rowCount()) {
        $id_pedido = $con->lastInsertId();
        $det = $con->prepare(
            "INSERT INTO pedido_detalle (id_pedido, id_producto, nombre, color, precio, cantidad)
             VALUES (?, ?, ?, ?, ?, ?)"
        );
        foreach ($lista as $p) {
            $det->execute([$id_pedido, $p['id'], $p['nombre'], $p['color'], $p['precio_final'], $p['cantidad']]);
        }
    } else {
        $sql = $con->prepare("SELECT id FROM pedidos WHERE stripe_sesion = ?");
        $sql->execute([$id_sesion]);
        $id_pedido = $sql->fetchColumn();
    }
    unset($_SESSION['carrito']);   // el carrito se vacía solo después de cobrar
    $num_cart = 0;
}

$titulo = $pagado ? 'Pago recibido | NEXORA' : 'No pudimos confirmar tu pago | NEXORA';
?>
<!DOCTYPE html>
<html lang="es">

<head><?php include 'back/cabeza.php'; ?></head>

<body>
    <?php include 'header.php'; ?>

    <main class="pagina contenedor">
        <div class="formulario formulario--ancho">
            <?php if ($pagado) { ?>
                <h1 class="pagina__titulo" style="font-size:2rem">Recibimos tu pago</h1>
                <div class="exito">
                    <p class="exito__texto">
                        <i class="bx bx-check-circle" aria-hidden="true"></i>
                        <span>
                            Tu pedido <strong>#<?php echo (int) $id_pedido; ?></strong> por
                            <strong><?php echo dinero($sesion['amount_total'] / 100); ?></strong> quedó pagado.
                            Te lo confirmamos por correo y WhatsApp, y sale por Estafeta en 3 a 7 días hábiles.
                        </span>
                    </p>
                    <div class="exito__acciones">
                        <a class="boton" href="index.php#catalogo">Seguir comprando</a>
                        <a class="boton boton--fantasma" href="ayuda.php#cambios">Cambios y devoluciones</a>
                    </div>
                </div>
            <?php } else { ?>
                <h1 class="pagina__titulo" style="font-size:2rem">No pudimos confirmar tu pago</h1>
                <div class="aviso">
                    Stripe todavía no reporta este pago como completado. Si ya te hicieron el cargo,
                    escríbenos por WhatsApp con la hora de tu compra y lo revisamos.
                </div>
                <div class="exito__acciones">
                    <a class="boton" href="realizarpago.php">Volver a intentar</a>
                    <a class="boton boton--fantasma" href="carrito.php">Ir al carrito</a>
                </div>
            <?php } ?>
        </div>
    </main>

    <?php include 'footer.php'; ?>
    <script src="<?php echo recurso('js/script.js'); ?>"></script>
</body>

</html>
