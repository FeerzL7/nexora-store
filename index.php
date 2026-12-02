<?php
require 'config/config.php';
require 'config/basededatos.php';
require 'back/carritoLista.php';
require 'back/piezas.php';

$db  = new Database();
$con = $db->conectar();

$sql = $con->prepare(
    "SELECT id, nombre, precio, descuento, id_categoria
     FROM productos WHERE activo = 1 ORDER BY id"
);
$sql->execute();
$productos = $sql->fetchAll(PDO::FETCH_ASSOC);

$sql = $con->prepare(
    "SELECT c.id, c.nombre, COUNT(p.id) AS piezas
     FROM categorias c
     LEFT JOIN productos p ON p.id_categoria = c.id AND p.activo = 1
     WHERE c.activo = 1
     GROUP BY c.id, c.nombre ORDER BY c.id"
);
$sql->execute();
$categorias = $sql->fetchAll(PDO::FETCH_ASSOC);

// Joyería para la tercera diapositiva: la primera pieza y el precio más bajo.
$joyas = array_values(array_filter($productos, fn($p) => (int) $p['id_categoria'] === 3));
$joya_desde = $joyas ? min(array_map(fn($p) => precioFinal($p['precio'], $p['descuento']), $joyas)) : 0;


// Una imagen representativa por categoría, para los discos.
$muestra = [];
foreach ($productos as $p) {
    $muestra[$p['id_categoria']] = $muestra[$p['id_categoria']] ?? $p['id'];
}

// Permite llegar desde el pie con una categoría ya elegida.
$filtro_inicial = filter_input(INPUT_GET, 'categoria', FILTER_VALIDATE_INT) ?: 0;

$titulo      = 'NEXORA | Donde empieza tu estilo';
$descripcion = 'Ropa, accesorios y joyería en un solo lugar. Envíos a todo México.';
?>
<!DOCTYPE html>
<html lang="es">

<head><?php include 'back/cabeza.php'; ?></head>

<body>
    <?php include 'header.php'; ?>

    <!-- carrusel de portada: tres mensajes del plan, se desliza con el dedo en el teléfono -->
    <section class="carrusel" aria-roledescription="carrusel" aria-label="Lo nuevo en NEXORA">
        <div class="carrusel__pista" id="carrusel_pista">

            <article class="diapo diapo--papel" aria-roledescription="diapositiva" aria-label="1 de 3">
                <div class="diapo__texto">
                    <p class="diapo__guia">Ropa, accesorios y joyería de acero</p>
                    <h1 class="diapo__titulo">Tu estilo empieza aquí</h1>
                    <p class="diapo__apoyo">
                        Piezas elegidas para combinar entre sí. Y llegan en días,
                        no en semanas.
                    </p>
                    <div class="diapo__acciones">
                        <a class="boton" href="#catalogo">Ver el catálogo</a>
                        <a class="boton boton--fantasma" href="#categorias">Explorar categorías</a>
                    </div>
                </div>
                <div class="diapo__marca" aria-hidden="true">
                    <span class="diapo__aro diapo__aro--relleno"></span>
                    <span class="diapo__aro diapo__aro--linea"></span>
                    <img class="diapo__pieza" src="<?php echo e(imagenProducto(2)); ?>" alt="">
                </div>
            </article>

            <article class="diapo diapo--tinta" aria-roledescription="diapositiva" aria-label="2 de 3">
                <div class="diapo__texto">
                    <p class="diapo__guia">Para tu primera compra</p>
                    <h2 class="diapo__titulo">15 % menos en tu primer pedido</h2>
                    <p class="diapo__apoyo">
                        Válido en el primer pedido de cada cliente durante los primeros seis meses
                        de NEXORA. No se acumula con otros descuentos.
                    </p>
                    <div class="diapo__acciones">
                        <a class="boton" href="#catalogo">Elegir mis piezas</a>
                        <a class="boton boton--claro-linea" href="ayuda.php#promociones">Ver condiciones</a>
                    </div>
                </div>
                <div class="diapo__marca" aria-hidden="true">
                    <span class="diapo__aro diapo__aro--relleno"></span>
                    <span class="diapo__aro diapo__aro--linea"></span>
                    <img class="diapo__pieza" src="<?php echo e(imagenProducto(4)); ?>" alt="">
                </div>
            </article>

            <?php if ($joyas) { ?>
            <article class="diapo diapo--rubor" aria-roledescription="diapositiva" aria-label="3 de 3">
                <div class="diapo__texto">
                    <p class="diapo__guia">Joyería de acero inoxidable 316L</p>
                    <h2 class="diapo__titulo">No se oxida con el agua ni con el sudor</h2>
                    <p class="diapo__apoyo">
                        Collares, pulseras, cadenas y arracadas para usar diario.
                        Desde <?php echo dinero($joya_desde); ?>.
                    </p>
                    <div class="diapo__acciones">
                        <a class="boton" href="index.php?categoria=3#catalogo">Ver joyería</a>
                    </div>
                </div>
                <div class="diapo__marca" aria-hidden="true">
                    <span class="diapo__aro diapo__aro--relleno"></span>
                    <span class="diapo__aro diapo__aro--linea"></span>
                    <img class="diapo__pieza" src="<?php echo e(imagenProducto($joyas[0]['id'])); ?>" alt="">
                </div>
            </article>
            <?php } ?>
        </div>

        <div class="carrusel__control">
            <button class="carrusel__flecha bx bx-chevron-left" type="button" data-carrusel="-1" aria-label="Diapositiva anterior"></button>
            <div class="carrusel__puntos" id="carrusel_puntos"></div>
            <button class="carrusel__flecha bx bx-chevron-right" type="button" data-carrusel="1" aria-label="Diapositiva siguiente"></button>
        </div>
    </section>

    <!-- franja de confianza: las condiciones del plan, antes de que las pregunten -->
    <div class="contenedor">
        <ul class="confianza">
            <li><i class="bx bxs-truck" aria-hidden="true"></i><span><strong>3 a 7 días hábiles</strong> a todo México</span></li>
            <li><i class="bx bx-gift" aria-hidden="true"></i><span><strong>Envío gratis</strong> desde <?php echo dinero(ENVIO_GRATIS); ?></span></li>
            <li><i class="bx bx-refresh" aria-hidden="true"></i><span><strong>30 días</strong> para cambiar la talla</span></li>
            <li><i class="bx bx-lock-alt" aria-hidden="true"></i><span><strong>Pago con tarjeta</strong> protegido</span></li>
        </ul>
    </div>

    <!-- categorías -->
    <section class="seccion contenedor" id="categorias">
        <div class="seccion__encabezado">
            <h2 class="seccion__titulo">Tres formas de armarte</h2>
            <p class="seccion__apoyo">
                Empieza por donde quieras. Cada categoría se filtra sola en el catálogo.
            </p>
        </div>

        <div class="categorias">
            <?php foreach ($categorias as $c) { ?>
                <a class="categoria aparece" href="#catalogo" data-ir-a="<?php echo (int) $c['id']; ?>">
                    <span class="categoria__disco">
                        <?php if (!empty($muestra[$c['id']])) { ?>
                            <img src="<?php echo e(imagenProducto($muestra[$c['id']])); ?>" alt="" loading="lazy">
                        <?php } ?>
                    </span>
                    <span>
                        <span class="categoria__nombre"><?php echo e($c['nombre']); ?></span>
                        <span class="categoria__conteo"><?php echo (int) $c['piezas']; ?> piezas</span>
                    </span>
                </a>
            <?php } ?>
        </div>
    </section>

    <!-- catálogo -->
    <section class="seccion contenedor" id="catalogo">
        <div class="seccion__encabezado">
            <h2 class="seccion__titulo">El catálogo</h2>
            <p class="seccion__apoyo">
                <?php echo count($productos); ?> piezas disponibles ahora mismo.
            </p>
        </div>

        <div class="filtros" role="group" aria-label="Filtrar por categoría">
            <button class="filtro<?php echo $filtro_inicial === 0 ? ' activo' : ''; ?>" data-filtro="0">Todo</button>
            <?php foreach ($categorias as $c) { ?>
                <button class="filtro<?php echo $filtro_inicial === (int) $c['id'] ? ' activo' : ''; ?>"
                        data-filtro="<?php echo (int) $c['id']; ?>"><?php echo e($c['nombre']); ?></button>
            <?php } ?>
        </div>

        <div class="rejilla" id="rejilla">
            <?php foreach ($productos as $row) { pintarPieza($row); } ?>
            <p class="vacio" id="sin_resultados" hidden>No hay piezas en esta categoría todavía.</p>
        </div>
    </section>

    <!-- promesas: la propuesta de valor del plan de negocios -->
    <section class="seccion seccion--rubor" id="promesas">
        <div class="contenedor">
            <div class="seccion__encabezado">
                <h2 class="seccion__titulo">Tres promesas que sí cumplimos</h2>
                <p class="seccion__apoyo">Lo que las plataformas grandes dejan descubierto.</p>
            </div>
            <ul class="promesas">
                <li class="promesa">
                    <p class="promesa__cifra">3 a 7 días</p>
                    <p>Tu pedido llega a cualquier parte de México en días hábiles, no en dos o tres semanas.</p>
                </li>
                <li class="promesa">
                    <p class="promesa__cifra">30 días</p>
                    <p>Para cambiar la talla o devolver la pieza sin costo. Las instrucciones vienen en tu paquete.</p>
                </li>
                <li class="promesa">
                    <p class="promesa__cifra">1 persona real</p>
                    <p>Te contesta por WhatsApp de lunes a sábado, de 10:00 a 20:00, y te ayuda a elegir tu talla.</p>
                </li>
            </ul>
        </div>
    </section>

    <!-- cierre: un último empujón antes del pie -->
    <section class="cierre contenedor">
        <h2 class="cierre__titulo">Elige tu primera pieza hoy</h2>
        <p class="cierre__texto">Si no te queda, la cambias gratis durante 30 días.</p>
        <a class="boton" href="#catalogo">Ver el catálogo</a>
    </section>

    <?php include 'footer.php'; ?>
    <script src="<?php echo recurso('js/script.js'); ?>"></script>
</body>

</html>
