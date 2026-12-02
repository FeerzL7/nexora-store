<?php
require 'config/config.php';
require 'config/basededatos.php';
require 'back/carritoLista.php';
require 'back/piezas.php';

$db  = new Database();
$con = $db->conectar();

$lista_carrito = obtenerCarrito($con);
$resumen       = resumenCarrito($lista_carrito);

// Sugerencias: primero la joyería más barata, que es la que alcanza para
// llegar al envío gratis (definición del producto, Unidad 2).
$en_carrito = array_map('intval', array_column($lista_carrito, 'id')) ?: [0];
$marcas     = implode(',', array_fill(0, count($en_carrito), '?'));
$sql = $con->prepare(
    "SELECT id, nombre, precio, descuento, id_categoria FROM productos
     WHERE activo = 1 AND id NOT IN ($marcas)
     ORDER BY (id_categoria = 3) DESC, precio, id LIMIT 4"
);
$sql->execute($en_carrito);
$sugerencias = $sql->fetchAll(PDO::FETCH_ASSOC);

$titulo = 'Tu carrito | NEXORA';
?>
<!DOCTYPE html>
<html lang="es">

<head><?php include 'back/cabeza.php'; ?></head>

<body>
    <?php include 'header.php'; ?>

    <main class="pagina contenedor">
        <?php if (!$lista_carrito) { ?>
            <h1 class="pagina__titulo">Tu carrito está vacío</h1>
            <div class="sin-nada">
                <p>Todavía no eliges nada. El catálogo tiene ropa, accesorios y joyería listos para llevarse.</p>
                <a class="boton" href="index.php#catalogo">Ver catálogo</a>
            </div>
        <?php } else { ?>
            <h1 class="pagina__titulo">Tu carrito</h1>

            <!-- barra de envío gratis: muestra cuánto falta y se actualiza al cambiar cantidades -->
            <div class="envio" id="envio" data-meta="<?php echo ENVIO_GRATIS; ?>">
                <p class="envio__texto" id="envio_texto">
                    <?php if ($resumen['falta_envio'] > 0) { ?>
                        Te faltan <strong><?php echo dinero($resumen['falta_envio']); ?></strong> para el envío gratis.
                    <?php } else { ?>
                        <strong>Tu pedido ya tiene envío gratis.</strong>
                    <?php } ?>
                </p>
                <div class="envio__barra" role="progressbar" aria-label="Avance hacia el envío gratis"
                     aria-valuemin="0" aria-valuemax="<?php echo ENVIO_GRATIS; ?>" aria-valuenow="<?php echo (int) min($resumen['subtotal'], ENVIO_GRATIS); ?>">
                    <span id="envio_relleno" style="width: <?php echo round(min(1, $resumen['subtotal'] / ENVIO_GRATIS) * 100); ?>%"></span>
                </div>
            </div>

            <div class="lineas" id="lineas_carrito">
                <?php foreach ($lista_carrito as $producto) {
                    $_id = (int) $producto['id']; ?>
                    <article class="linea" id="linea_<?php echo $_id; ?>">
                        <a class="linea__foto" href="<?php echo e(enlaceProducto($_id)); ?>">
                            <img src="<?php echo e(imagenProducto($_id)); ?>"
                                 alt="<?php echo e($producto['nombre']); ?>" loading="lazy">
                        </a>

                        <div>
                            <a class="linea__nombre" href="<?php echo e(enlaceProducto($_id)); ?>">
                                <?php echo e($producto['nombre']); ?>
                            </a>
                            <p class="linea__unitario">
                                <?php echo PRECIO . number_format($producto['precio_final'], 2, '.', ','); ?> por pieza
                                <?php if ($producto['color']) { ?><br>Color: <?php echo e($producto['color']); ?><?php } ?>
                            </p>
                        </div>

                        <div>
                            <label class="solo-lectores" for="cantidad_<?php echo $_id; ?>">
                                Cantidad de <?php echo e($producto['nombre']); ?>
                            </label>
                            <input class="cantidad" type="number" min="1" max="10" step="1"
                                   value="<?php echo (int) $producto['cantidad']; ?>"
                                   id="cantidad_<?php echo $_id; ?>"
                                   onchange="actualizaCantidad(this.value, <?php echo $_id; ?>)">
                        </div>

                        <div class="linea__subtotal" id="subtotal_<?php echo $_id; ?>">
                            <?php echo PRECIO . number_format($producto['subtotal'], 2, '.', ','); ?>
                        </div>

                        <button class="linea__quitar bx bx-trash" type="button"
                                aria-label="Quitar <?php echo e($producto['nombre']); ?> del carrito"
                                onclick="mostrarModal(<?php echo $_id; ?>, '<?php echo e(addslashes($producto['nombre'])); ?>')"></button>
                    </article>
                <?php } ?>
            </div>

            <div class="resumen">
                <dl class="resumen__desglose">
                    <div><dt>Subtotal (<span id="conteo_piezas"><?php echo (int) $resumen['piezas']; ?></span> piezas)</dt>
                        <dd id="r_subtotal"><?php echo dinero($resumen['subtotal']); ?></dd></div>
                    <div id="r_fila_descuento"<?php echo $resumen['descuento'] ? '' : ' hidden'; ?>>
                        <dt><?php echo DESC_VOLUMEN; ?> % por <?php echo PIEZAS_VOLUMEN; ?> piezas o más</dt>
                        <dd id="r_descuento">−<?php echo dinero($resumen['descuento']); ?></dd></div>
                    <div><dt>Envío</dt>
                        <dd id="r_envio"><?php echo $resumen['envio'] ? dinero($resumen['envio']) : 'Gratis'; ?></dd></div>
                </dl>
                <div>
                    <p class="resumen__etiqueta">Total con IVA (<?php echo MONEDA; ?>)</p>
                    <p class="resumen__total" id="total"><?php echo dinero($resumen['total']); ?></p>
                </div>
                <?php if (isset($_SESSION['user_cliente'])) { ?>
                    <a href="realizarpago.php" class="boton">Continuar con el pago</a>
                <?php } else { ?>
                    <a href="login.php?pago" class="boton">Iniciar sesión para pagar</a>
                <?php } ?>
                <p class="resumen__seguro"><i class="bx bx-lock-alt" aria-hidden="true"></i> Pago con tarjeta protegido. Descuentos no acumulables; <a href="ayuda.php#promociones">ver condiciones</a>.</p>
            </div>
        <?php } ?>

        <?php if ($sugerencias) { ?>
            <section class="seccion">
                <div class="seccion__encabezado">
                    <h2 class="seccion__titulo"><?php echo $lista_carrito ? 'Agrega también' : 'Para empezar'; ?></h2>
                    <?php if ($lista_carrito && $falta_envio > 0) { ?>
                        <p class="seccion__apoyo">Cualquiera de estas te acerca al envío gratis.</p>
                    <?php } ?>
                </div>
                <div class="rejilla">
                    <?php foreach ($sugerencias as $row) { pintarPieza($row); } ?>
                </div>
            </section>
        <?php } ?>
    </main>

    <div class="dialogo" id="eliminaModal" role="dialog" aria-modal="true" aria-labelledby="dialogo_titulo">
        <div class="dialogo__caja">
            <h2 class="dialogo__titulo" id="dialogo_titulo">Quitar del carrito</h2>
            <p class="dialogo__texto" id="dialogo_texto">¿Quitas esta pieza de tu carrito?</p>
            <div class="dialogo__acciones">
                <button class="boton" type="button" onclick="eliminar()">Quitar</button>
                <button class="boton boton--fantasma" type="button" onclick="ocultarModal()">Conservarla</button>
            </div>
        </div>
    </div>

    <?php include 'footer.php'; ?>
    <script src="<?php echo recurso('js/script.js'); ?>"></script>
</body>

</html>
