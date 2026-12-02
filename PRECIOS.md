# NEXORA — precios del catálogo

Los precios del sitio son los del **catálogo de arranque cotizado en el Estudio
Técnico (Unidad 3, Tabla 3)**, el mismo que usa el Plan de Negocios (Tabla 3).
Sustituye al catálogo ilustrativo de la política de precios (Unidad 2), que
usaba piezas de hasta $999 sin cotización real.

Regla (política de precios, regla 1): `precio = costo ÷ (1 − margen de la línea)`,
redondeado hacia arriba a terminación en 9. Márgenes: **45 % ropa, 50 % accesorios,
55 % joyería**. Precios con IVA incluido. Costos consultados el 22 de noviembre de 2026.

| # | Pieza | Línea | Proveedor | Costo | Precio |
|---|---|---|---|---:|---:|
| 1 | Playera boxy de algodón (sustituye a la playera lisa 200 g) | Ropa | Trama Store | $110.00 | $209 |
| 2 | Sweater juvenil Cora (M0012) | Ropa | Modalandia | $239.00 | $439 |
| 3 | Pantalón wide leg de mezclilla BL6511 (sustituye al top juvenil) | Ropa | Balam Denim | $219.45 | $399 |
| 4 | Vestido navideño M8911 / M8912 (sustituye a la chamarra Diana) | Ropa | Modalandia | $305.00 | $559 |
| 5 | Pantalón slim hombre B Basic BB0126 (sustituye a la chamarra Mina) | Ropa | Balam Denim | $340.45 | $619 |
| 6 | Lentes de sol ovalados (L4153) | Accesorios | Mayoreo 21 | $96.05 | $199 |
| 7 | Lentes de sol cat eye (CAJA0156) | Accesorios | Mayoreo 21 | $51.00 | $109 |
| 8 | Collar dorado con dije óvalo | Joyería | Luxis | $107.50 | $239 |
| 9 | Pulsera combinada con dije de 14 mm | Joyería | Luxis | $115.00 | $259 |
| 10 | Cadena dorada cola de ratón, 50 cm | Joyería | Luxis | $49.50 | $119 |
| 11 | Arracada plateada circular, 15 mm | Joyería | Luxis | $35.00 | $79 |
| 12 | Pulsera dorada con perlas y esferas | Joyería | Luxis | $52.50 | $119 |

Luxis: precio al público menos el 50 % de mayoreo que publica.

**Sustituciones (diciembre de 2026).** Las piezas 1, 4 y 5 de la Tabla 3 no tienen
foto publicada por su proveedor (Trama Store no fotografía la playera de 200 g y
el sitio de Samva da error en las fotos de las chamarras). Se sustituyeron por
piezas de los mismos proveedores evaluados, con foto y precio publicados, y con
la misma regla de precio (45 % en ropa). El vestido y el sweater son de la
temporada navideña, que el Plan de Negocios señala como la primera gran temporada;
al terminar se rotan, como prevé el catálogo de rotación mensual. Esto se aparta
de la Tabla 3 del Plan de Negocios: conviene mencionarlo si se presenta el sitio.

**Variedad de la línea de ropa.** Para cubrir prenda superior e inferior de hombre
y de mujer y un vestido, el top juvenil y el sweater navideño se sustituyeron por
dos pantalones de Balam Denim (Distribuidora C-Mar S. de R.L. de C.V., Zapopan,
Jalisco), marca mexicana que da 45 % de descuento de mayoreo sobre el precio
marcado desde 15 piezas. Con el margen de 45 % el precio de venta coincide con su
precio marcado. El pantalón de hombre queda en $619: arriba del rango de $179 a
$599 usado al cotizar, pero dentro del rango de $179 a $999 de la Definición del
producto (Unidad 2). Balam no publica la composición de la tela ni menciona
factura en su sitio: hay que confirmarlo al cotizar. Ningún proveedor evaluado
(Modalandia, Trama Store, Samva, Euro Cotton) vende pantalones.

## Descuentos y envío en el sitio

Según la política de precios (reglas 4, 5 y 8) y el plan de negocios:

- **Sin descuentos por pieza.** Los descuentos son por pedido y no se acumulan; ninguno pasa del 20 %.
- **10 % desde tres piezas** en el mismo pedido: el carrito lo aplica solo.
- **15 % en el primer pedido** (primeros seis meses) y **10 % de estudiante**: se aplican al confirmar el pedido, porque el sitio todavía no registra pedidos ni credenciales.
- **Envío gratis desde $900** en productos, antes de aplicar el descuento; abajo de eso, **$99** de tarifa fija.
- **Entrega en 3 a 7 días hábiles** por Estafeta terrestre.

Las constantes están en `back/ayudas.php` (`ENVIO_GRATIS`, `COSTO_ENVIO`,
`PIEZAS_VOLUMEN`, `DESC_VOLUMEN`) y el cálculo en `resumenCarrito()` de
`back/carritoLista.php`.
