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
| 1 | Playera lisa de algodón peinado 200 g | Ropa | Trama Store | $95.00 | $179 |
| 2 | Sweater juvenil Cora (M0012) | Ropa | Modalandia | $239.00 | $439 |
| 3 | Top juvenil (M0013) | Ropa | Modalandia | $229.00 | $419 |
| 4 | Chamarra Diana, unitalla | Ropa | Samva Confecciones | $225.00 | $419 |
| 5 | Chamarra Mina, unitalla | Ropa | Samva Confecciones | $270.00 | $499 |
| 6 | Lentes de sol ovalados (L4153) | Accesorios | Mayoreo 21 | $96.05 | $199 |
| 7 | Lentes de sol cat eye (CAJA0156) | Accesorios | Mayoreo 21 | $51.00 | $109 |
| 8 | Collar dorado con dije óvalo | Joyería | Luxis | $107.50 | $239 |
| 9 | Pulsera combinada con dije de 14 mm | Joyería | Luxis | $115.00 | $259 |
| 10 | Cadena dorada cola de ratón, 50 cm | Joyería | Luxis | $49.50 | $119 |
| 11 | Arracada plateada circular, 15 mm | Joyería | Luxis | $35.00 | $79 |
| 12 | Pulsera dorada con perlas y esferas | Joyería | Luxis | $52.50 | $119 |

Luxis: precio al público menos el 50 % de mayoreo que publica.

## Descuentos y envío en el sitio

Según la política de precios (reglas 4, 5 y 8) y el plan de negocios:

- **Sin descuentos por pieza.** Los descuentos son por pedido y no se acumulan; ninguno pasa del 20 %.
- **10 % desde tres piezas** en el mismo pedido: el carrito lo aplica solo.
- **15 % en el primer pedido** (primeros seis meses) y **10 % de estudiante**: se aplican al confirmar el pedido, porque el sitio todavía no registra pedidos ni credenciales.
- **Envío gratis desde $900** (ya con el descuento); abajo de eso, **$99** de tarifa fija.
- **Entrega en 3 a 7 días hábiles** por Estafeta terrestre.

Las constantes están en `back/ayudas.php` (`ENVIO_GRATIS`, `COSTO_ENVIO`,
`PIEZAS_VOLUMEN`, `DESC_VOLUMEN`) y el cálculo en `resumenCarrito()` de
`back/carritoLista.php`.
