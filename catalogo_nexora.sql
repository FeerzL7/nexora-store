-- ============================================================
-- NEXORA - catálogo de arranque
-- Las doce piezas cotizadas en el Estudio Técnico (Unidad 3, Tabla 3) y
-- usadas en el Plan de Negocios (Tabla 3). Sustituye al catálogo ilustrativo
-- de la política de precios (Unidad 2).
-- Precio = costo ÷ (1 − margen de la línea): 45 % ropa, 50 % accesorios,
-- 55 % joyería, redondeado hacia arriba a terminación en 9. Precios con IVA.
-- Sin descuentos por pieza: los descuentos son por pedido (volumen, primer
-- pedido, estudiante), no se acumulan y nunca pasan del 20 %.
-- Requiere haber ejecutado antes migracion_nexora.sql (crea `categorias`).
-- ============================================================

UPDATE categorias SET nombre = 'Joyería' WHERE id = 3;

DELETE FROM productos;
ALTER TABLE productos AUTO_INCREMENT = 1;

INSERT INTO productos (id, nombre, descripcion, precio, descuento, id_categoria, activo) VALUES
-- Ropa
(1, 'Playera lisa de algodón peinado',
 '100 % algodón peinado de 200 gramos, cuello redondo y corte recto. La base que combina con todo lo demás del catálogo.',
 179.00, 0, 1, 1),

(2, 'Sweater juvenil Cora',
 'Sweater de punto para los días frescos, confeccionado en Moroleón, Guanajuato. Escríbenos por WhatsApp y te pasamos las medidas de cada talla.',
 439.00, 0, 1, 1),

(3, 'Top juvenil',
 'Top de moda juvenil confeccionado en Moroleón, Guanajuato. Funciona solo o debajo de una chamarra del catálogo.',
 419.00, 0, 1, 1),

(4, 'Chamarra Diana',
 'Chamarra unitalla confeccionada en Moroleón, Guanajuato. Ponla sobre una playera o un top y el atuendo queda listo.',
 419.00, 0, 1, 1),

(5, 'Chamarra Mina',
 'Chamarra unitalla confeccionada en Moroleón, Guanajuato. Si no sabes cómo te va a quedar, pregúntanos por WhatsApp antes de pedirla.',
 499.00, 0, 1, 1),

-- Accesorios
(6, 'Lentes de sol ovalados',
 'Micas ovaladas en tono rosa, sin armazón y con patas metálicas doradas. Completan el atuendo sin robarle protagonismo.',
 199.00, 0, 2, 1),

(7, 'Lentes de sol cat eye',
 'Montura cat eye con las puntas hacia arriba. Llegan en colores surtidos: pregúntanos por WhatsApp cuáles hay antes de pedir.',
 109.00, 0, 2, 1),

-- Joyería de acero inoxidable 316L
(8, 'Collar dorado con dije óvalo',
 'Acero inoxidable 316L con acabado dorado y dije en forma de óvalo. No se oxida con el agua ni con el sudor.',
 239.00, 0, 3, 1),

(9, 'Pulsera combinada con dije',
 'Acero inoxidable 316L con dije de 14 mm. Se ve bien sola o junto a la pulsera de perlas.',
 259.00, 0, 3, 1),

(10, 'Cadena dorada cola de ratón',
 'Cadena de 50 cm en acero inoxidable 316L con acabado dorado. Úsala sola o cuélgale un dije.',
 119.00, 0, 3, 1),

(11, 'Arracada plateada circular',
 'Arracada circular de 15 mm en acero inoxidable 316L, acabado plateado. Para usar a diario.',
 79.00, 0, 3, 1),

(12, 'Pulsera dorada con perlas y esferas',
 'Acero inoxidable 316L con acabado dorado, perlas y esferas. El detalle final que sube el atuendo.',
 119.00, 0, 3, 1);
