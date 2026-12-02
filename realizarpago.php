<?php
require 'config/config.php';
require 'config/basededatos.php';
require 'back/carritoLista.php';

$db  = new Database();
$con = $db->conectar();

if (!isset($_SESSION['user_cliente'])) {
    header('Location: login.php?pago');
    exit;
}

$lista_carrito = obtenerCarrito($con);
$resumen       = resumenCarrito($lista_carrito);

if (!$lista_carrito) {
    header('Location: carrito.php');
    exit;
}

$titulo = 'Resumen de tu compra | NEXORA';
?>
<!DOCTYPE html>
<html lang="es">

<head><?php include 'back/cabeza.php'; ?></head>

<body>
    <?php include 'header.php'; ?>

    <main class="pagina contenedor">
        <h1 class="pagina__titulo">Revisa tu pedido</h1>

        <div class="lineas">
            <?php foreach ($lista_carrito as $producto) { ?>
                <article class="linea">
                    <span class="linea__foto">
                        <img src="<?php echo e(imagenProducto($producto['id'])); ?>"
                             alt="<?php echo e($producto['nombre']); ?>" loading="lazy">
                    </span>
                    <div>
                        <p class="linea__nombre"><?php echo e($producto['nombre']); ?></p>
                        <p class="linea__unitario">
                            <?php echo (int) $producto['cantidad']; ?> ×
                            <?php echo PRECIO . number_format($producto['precio_final'], 2, '.', ','); ?>
                            <?php if ($producto['color']) { ?><br>Color: <?php echo e($producto['color']); ?><?php } ?>
                        </p>
                    </div>
                    <div></div>
                    <div class="linea__subtotal">
                        <?php echo PRECIO . number_format($producto['subtotal'], 2, '.', ','); ?>
                    </div>
                    <div></div>
                </article>
            <?php } ?>
        </div>

        <div class="resumen">
            <dl class="resumen__desglose">
                <div><dt>Subtotal (<?php echo (int) $resumen['piezas']; ?> piezas)</dt><dd><?php echo dinero($resumen['subtotal']); ?></dd></div>
                <?php if ($resumen['descuento']) { ?>
                    <div><dt><?php echo DESC_VOLUMEN; ?> % por <?php echo PIEZAS_VOLUMEN; ?> piezas o más</dt><dd>−<?php echo dinero($resumen['descuento']); ?></dd></div>
                <?php } ?>
                <div><dt>Envío por Estafeta, 3 a 7 días hábiles</dt><dd><?php echo $resumen['envio'] ? dinero($resumen['envio']) : 'Gratis'; ?></dd></div>
            </dl>
            <div>
                <p class="resumen__etiqueta">Total a pagar con IVA (<?php echo MONEDA; ?>)</p>
                <p class="resumen__total"><?php echo dinero($resumen['total']); ?></p>
            </div>
            <a class="boton boton--fantasma" href="carrito.php"
               style="color:var(--papel);border-color:var(--papel)">Volver al carrito</a>
        </div>

        <p class="enlace-apoyo">
            Al pagar aceptas los <a href="ayuda.php#terminos">términos y condiciones</a>.
            Usamos tus datos solo para procesar, enviar y dar seguimiento a tu pedido;
            consulta el <a href="ayuda.php#privacidad">aviso de privacidad</a>.
        </p>
        <?php if (filter_input(INPUT_GET, 'error') === 'pago') { ?>
            <div class="aviso">No pudimos abrir la página de pago. Inténtalo de nuevo en un momento.</div>
        <?php } ?>

        <form action="crear_pago.php" method="post" class="pagar">
            <button class="boton boton--grande" type="submit">
                <i class="bx bx-lock-alt" aria-hidden="true"></i>
                Pagar <?php echo dinero($resumen['total']); ?> con tarjeta
            </button>
            <p class="pagar__nota">Pagas en la página segura de Stripe. NEXORA nunca ve los datos de tu tarjeta.</p>
        </form>
    </main>

    <?php include 'footer.php'; ?>
    <script src="<?php echo recurso('js/script.js'); ?>"></script>
</body>

</html>
