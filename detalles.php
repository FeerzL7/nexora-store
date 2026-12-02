<?php
require 'config/config.php';
require 'config/basededatos.php';
require 'back/carritoLista.php';
require 'back/piezas.php';

$db  = new Database();
$con = $db->conectar();

$id    = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
$token = (string) filter_input(INPUT_GET, 'token');

// Sin token válido no se abre la ficha: el enlace se alteró o es viejo.
$enlace_invalido = $id && !hash_equals(tokenProducto($id), $token);
if ($enlace_invalido) {
    $id = false;
}

$producto = false;
if ($id) {
    $sql = $con->prepare(
        "SELECT p.id, p.nombre, p.descripcion, p.precio, p.descuento, p.id_categoria,
                COALESCE(c.nombre, 'Catálogo') AS categoria
         FROM productos p
         LEFT JOIN categorias c ON c.id = p.id_categoria
         WHERE p.id = ? AND p.activo = 1 LIMIT 1"
    );
    $sql->execute([$id]);
    $producto = $sql->fetch(PDO::FETCH_ASSOC);
}

$relacionados = [];

if (!$producto) {
    http_response_code(404);
    $titulo = 'Producto no encontrado | NEXORA';
} else {
    $titulo      = $producto['nombre'] . ' | NEXORA';
    $descripcion = recorta($producto['descripcion'], 150);
    $final       = precioFinal($producto['precio'], $producto['descuento']);

    // Galería: portada y vistas extra; con opciones de color, la primera opción
    // es la que se ve al abrir la ficha.
    $imagenes = imagenesProducto($producto['id']);
    $opciones = opcionesProducto($producto['id']);
    $inicial  = $opciones ? $opciones[0]['imagen'] : $imagenes[0];

    $sql = $con->prepare(
        "SELECT id, nombre, precio, descuento, id_categoria
         FROM productos WHERE activo = 1 AND id_categoria = ? AND id <> ?
         ORDER BY RAND() LIMIT 4"
    );
    $sql->execute([$producto['id_categoria'], $producto['id']]);
    $relacionados = $sql->fetchAll(PDO::FETCH_ASSOC);

    [$llega_desde, $llega_hasta] = fechaEntrega();
}
?>
<!DOCTYPE html>
<html lang="es">

<head><?php include 'back/cabeza.php'; ?></head>

<body>
    <?php include 'header.php'; ?>

    <?php if (!$producto) { ?>
        <main class="pagina contenedor">
            <div class="sin-nada">
                <?php if ($enlace_invalido) { ?>
                    <h1 class="pagina__titulo">Este enlace no es válido</h1>
                    <p>La dirección del producto se modificó o es de una versión anterior. Búscalo en el catálogo.</p>
                <?php } else { ?>
                    <h1 class="pagina__titulo">Esta pieza ya no está</h1>
                    <p>El enlace apunta a un producto que se agotó o se dio de baja. El catálogo completo sigue aquí.</p>
                <?php } ?>
                <a class="boton" href="index.php#catalogo">Ver catálogo</a>
            </div>
        </main>
    <?php } else { ?>
        <main class="contenedor">
            <div class="ficha">
                <div class="ficha__galeria">
                    <div class="ficha__principal">
                        <img id="ficha_imagen" src="<?php echo e($inicial); ?>"
                             alt="<?php echo e($producto['nombre']); ?>">
                    </div>
                    <?php if ($opciones) { ?>
                        <p class="ficha__aviso-ia" id="ficha_aviso_ia"<?php echo $opciones[0]['ia'] ? '' : ' hidden'; ?>>
                            Imagen ilustrativa del color, generada con IA a partir de la foto del proveedor.
                            El tono real puede variar; pregúntanos por WhatsApp si tienes dudas.
                        </p>
                    <?php } ?>
                    <?php if (count($imagenes) > 1) { ?>
                        <div class="ficha__miniaturas" role="group" aria-label="Vistas del producto">
                            <?php foreach ($imagenes as $i => $img) { ?>
                                <button type="button" class="ficha__miniatura<?php echo $i ? '' : ' activa'; ?>"
                                        data-imagen="<?php echo e($img); ?>"
                                        aria-label="Ver imagen <?php echo $i + 1; ?> de <?php echo count($imagenes); ?>"
                                        aria-pressed="<?php echo $i ? 'false' : 'true'; ?>">
                                    <img src="<?php echo e($img); ?>" alt="" loading="lazy">
                                </button>
                            <?php } ?>
                        </div>
                    <?php } ?>
                </div>

                <div>
                    <p class="ficha__migas">
                        <a href="index.php#catalogo">Catálogo</a> /
                        <a href="index.php?categoria=<?php echo (int) $producto['id_categoria']; ?>#catalogo"><?php echo e($producto['categoria']); ?></a>
                    </p>

                    <h1 class="ficha__titulo"><?php echo e($producto['nombre']); ?></h1>

                    <p class="ficha__precio">
                        <?php echo PRECIO . number_format($final, 2, '.', ','); ?>
                        <?php if ($producto['descuento'] > 0) { ?>
                            <del><?php echo PRECIO . number_format($producto['precio'], 2, '.', ','); ?></del>
                            <span class="ficha__etiqueta"><?php echo (int) $producto['descuento']; ?>% menos</span>
                        <?php } ?>
                    </p>

                    <p class="ficha__descripcion"><?php echo nl2br(e($producto['descripcion'])); ?></p>

                    <?php if ($opciones) { ?>
                        <div class="opciones" data-producto="<?php echo (int) $producto['id']; ?>">
                            <p class="opciones__titulo">Color: <strong id="opcion_nombre"><?php echo e($opciones[0]['nombre']); ?></strong></p>
                            <div class="opciones__lista" role="radiogroup" aria-label="Color">
                                <?php foreach ($opciones as $i => $op) { ?>
                                    <button type="button" class="opcion<?php echo $i ? '' : ' activa'; ?>" role="radio"
                                            aria-checked="<?php echo $i ? 'false' : 'true'; ?>"
                                            data-imagen="<?php echo e($op['imagen']); ?>"
                                            data-nombre="<?php echo e($op['nombre']); ?>"
                                            data-ia="<?php echo $op['ia'] ? '1' : '0'; ?>"
                                            title="<?php echo e($op['nombre']); ?>">
                                        <img src="<?php echo e($op['imagen']); ?>" alt="" loading="lazy">
                                        <span class="solo-lectores"><?php echo e($op['nombre']); ?></span>
                                    </button>
                                <?php } ?>
                            </div>
                        </div>
                    <?php } ?>

                    <div class="ficha__acciones">
                        <button class="boton boton--grande" type="button"
                                onclick="addProducto(<?php echo (int) $producto['id']; ?>, '<?php echo e(addslashes($producto['nombre'])); ?>')">
                            <i class="bx bx-cart-add" aria-hidden="true"></i> Agregar al carrito
                        </button>
                        <a class="boton boton--fantasma" href="carrito.php">Ir al carrito</a>
                    </div>

                    <ul class="garantias">
                        <li>
                            <i class="bx bxs-truck" aria-hidden="true"></i>
                            <span>Llega entre el <strong><?php echo e($llega_desde); ?></strong> y el <strong><?php echo e($llega_hasta); ?></strong>.
                            Envío gratis desde <?php echo dinero(ENVIO_GRATIS); ?>; abajo de eso cuesta <?php echo dinero(COSTO_ENVIO); ?>.</span>
                        </li>
                        <li><i class="bx bx-message-rounded-dots" aria-hidden="true"></i><span>¿Dudas con la talla? Te asesoramos por WhatsApp de lunes a sábado, de 10:00 a 20:00.</span></li>
                        <li><i class="bx bx-refresh" aria-hidden="true"></i><span>Si no te queda, la cambias o la devuelves sin costo durante 30 días.</span></li>
                        <li><i class="bx bx-lock-alt" aria-hidden="true"></i><span>Pago con tarjeta por Stripe: nunca vemos ni guardamos los datos de tu tarjeta.</span></li>
                    </ul>
                </div>
            </div>

            <?php if ($relacionados) { ?>
                <section class="seccion">
                    <div class="seccion__encabezado">
                        <h2 class="seccion__titulo">Combina con</h2>
                    </div>
                    <div class="rejilla">
                        <?php foreach ($relacionados as $row) { pintarPieza($row); } ?>
                    </div>
                </section>
            <?php } ?>
        </main>

        <div class="compra-fija" id="compra_fija">
            <div>
                <p class="compra-fija__nombre"><?php echo e($producto['nombre']); ?></p>
                <p class="compra-fija__precio"><?php echo dinero($final); ?></p>
            </div>
            <button class="boton" type="button"
                    onclick="addProducto(<?php echo (int) $producto['id']; ?>, '<?php echo e(addslashes($producto['nombre'])); ?>')">
                <i class="bx bx-cart-add" aria-hidden="true"></i> Agregar
            </button>
        </div>
    <?php } ?>

    <?php include 'footer.php'; ?>
    <script src="<?php echo recurso('js/script.js'); ?>"></script>
</body>

</html>
