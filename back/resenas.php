<?php
/**
 * Reseñas de clientes.
 * shortcut: son reseñas ficticias escritas para la demo de la materia de
 * Cultura Empresarial; antes de vender de verdad hay que sustituirlas por
 * reseñas reales (o quitarlas), porque publicar opiniones inventadas engaña al cliente.
 */
const RESENAS = [
    ['nombre' => 'Daniela R.', 'ciudad' => 'Saltillo',       'producto' => 1,  'nota' => 5,
     'texto'  => 'La pedí un martes y el viernes ya la traía puesta. El algodón sí es grueso, no como en otras tiendas.'],
    ['nombre' => 'Marco A.',   'ciudad' => 'Monterrey',      'producto' => 4,  'nota' => 5,
     'texto'  => 'Por fin un cargo que no se ve de gimnasio. Las bolsas sí sirven: me caben las llaves y la cartera.'],
    ['nombre' => 'Sofía G.',   'ciudad' => 'Piedras Negras', 'producto' => 10, 'nota' => 5,
     'texto'  => 'Llevo dos meses usándolas diario, hasta para bañarme, y siguen igual que el primer día.'],
    ['nombre' => 'Luis F.',    'ciudad' => 'Torreón',        'producto' => 5,  'nota' => 4,
     'texto'  => 'Cambié el color de la gorra sin pagar nada extra. El cambio llegó en tres días.'],
    ['nombre' => 'Ana P.',     'ciudad' => 'Nueva Rosita',   'producto' => 6,  'nota' => 5,
     'texto'  => 'Le cabe la laptop de 15 pulgadas y todavía el lonche. La lona aguanta el trote diario.'],
    ['nombre' => 'Jimena T.',  'ciudad' => 'CDMX',           'producto' => 9,  'nota' => 5,
     'texto'  => 'Me lo regalé de cumpleaños y ya pedí otro igual para mi hermana.'],
];

/** Pinta una lista de reseñas como renglón deslizable. $nombres: id => nombre del producto. */
function pintarResenas(array $lista, array $nombres = [])
{
    ?>
    <div class="resenas" tabindex="0" aria-label="Reseñas de clientes">
        <?php foreach ($lista as $r) {
            $iniciales = recorta($r['nombre'], 1); ?>
            <figure class="resena">
                <p class="resena__nota">
                    <?php echo estrellas($r['nota']); ?>
                    <span class="solo-lectores"><?php echo (int) $r['nota']; ?> de 5</span>
                </p>
                <blockquote class="resena__texto"><?php echo e($r['texto']); ?></blockquote>
                <figcaption class="resena__autor">
                    <span class="resena__avatar" aria-hidden="true"><?php echo e($iniciales); ?></span>
                    <span>
                        <strong><?php echo e($r['nombre']); ?></strong>
                        <span class="resena__dato">
                            <?php echo e($r['ciudad']); ?>
                            <?php if (!empty($nombres[$r['producto']])) { ?>
                                <br>Compró <a href="detalles.php?id=<?php echo (int) $r['producto']; ?>"><?php echo e($nombres[$r['producto']]); ?></a>
                            <?php } ?>
                        </span>
                    </span>
                </figcaption>
            </figure>
        <?php } ?>
    </div>
    <?php
}
