-- ============================================================
-- NEXORA - catálogo de arranque
-- Las doce piezas cotizadas en el Estudio Técnico (Unidad 3, Tabla 3) y
-- usadas en el Plan de Negocios (Tabla 3), salvo las piezas 1, 3, 4 y 5: se sustituyeron para tener foto publicada y una
-- línea de ropa completa (superior e inferior de hombre y de mujer, y vestido),
-- con la misma regla de precio. Ver PRECIOS.md.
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
(1, 'Playera boxy de algodón',
 'Corte boxy, un poco más amplio del cuerpo, en algodón de alta calidad. Los colores van según existencia: confírmalo por WhatsApp antes de pedir.',
 209.00, 0, 1, 1),

(2, 'Sweater juvenil Cora',
 'Sweater de punto para los días frescos, confeccionado en Moroleón, Guanajuato. Escríbenos por WhatsApp y te pasamos las medidas de cada talla.',
 439.00, 0, 1, 1),

(3, 'Pantalón wide leg de mezclilla',
 'Jean de tiro alto y pierna amplia que alarga la figura. Marca mexicana Balam Denim (Zapopan, Jalisco). Tallas 0 a 13; la composición exacta de la tela te la confirmamos por WhatsApp.',
 399.00, 0, 1, 1),

(4, 'Vestido navideño',
 'Vestido juvenil de punto, manga larga, con grabado de motivos navideños. Confeccionado en Moroleón, Guanajuato. Edición de temporada.',
 559.00, 0, 1, 1),

(5, 'Pantalón slim para hombre',
 'Corte slim que estiliza sin apretar, para looks casuales o semiformales. Línea B Basic de la marca mexicana Balam Denim (Zapopan, Jalisco). Tallas 28 a 38; la composición de la tela te la confirmamos por WhatsApp.',
 619.00, 0, 1, 1),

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
