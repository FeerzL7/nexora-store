<?php
/**
 * Pinta una tarjeta de producto. Se usa en la portada, en la ficha
 * (relacionados) y en el carrito (sugerencias), para que se vea igual en todas partes.
 */
function pintarPieza(array $row)
{
    $id      = (int) $row['id'];
    $final   = precioFinal($row['precio'], $row['descuento']);
    $oferta  = $row['descuento'] > 0;
    $enlace  = 'detalles.php?id=' . $id;
    [$nota, $resenas] = calificacion($id);
    ?>
    <article class="pieza aparece" data-categoria="<?php echo (int) $row['id_categoria']; ?>">
        <a class="pieza__visual" href="<?php echo $enlace; ?>">
            <span class="pieza__plato" aria-hidden="true"></span>
            <span class="pieza__aro" aria-hidden="true"></span>
            <img class="pieza__foto" src="<?php echo e(imagenProducto($id)); ?>"
                 alt="<?php echo e($row['nombre']); ?>" loading="lazy">
            <?php if ($oferta) { ?>
                <span class="pieza__oferta">-<?php echo (int) $row['descuento']; ?>%</span>
            <?php } ?>
            <?php if (esMasVendido($id)) { ?>
                <span class="pieza__sello">Más vendido</span>
            <?php } ?>
        </a>

        <p class="pieza__nota">
            <?php echo estrellas($nota); ?>
            <span><?php echo number_format($nota, 1); ?> <span class="pieza__resenas">(<?php echo $resenas; ?>)</span></span>
        </p>

        <h3 class="pieza__nombre"><a href="<?php echo $enlace; ?>"><?php echo e($row['nombre']); ?></a></h3>

        <p class="pieza__precio">
            <?php if ($oferta) { ?>
                <strong class="rebajado"><?php echo dinero($final); ?></strong>
                <del><?php echo dinero($row['precio']); ?></del>
            <?php } else { ?>
                <strong><?php echo dinero($row['precio']); ?></strong>
            <?php } ?>
        </p>

        <button class="pieza__agregar" type="button"
                onclick="addProducto(<?php echo $id; ?>, '<?php echo e(addslashes($row['nombre'])); ?>')">
            <i class="bx bx-cart-add" aria-hidden="true"></i> Agregar<span class="pieza__extra"> al carrito</span>
        </button>
    </article>
    <?php
}
