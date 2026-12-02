# Guía: cobrar con Stripe en NEXORA

> **Ya implementado (modo de prueba).** El cobro funciona con `crear_pago.php`,
> `pago_exitoso.php`, `back/stripe.php` y las tablas de `pedidos_nexora.sql`.
> En lugar de la librería stripe-php (sección 3), `back/stripe.php` llama a la
> API de Stripe directamente con curl: no hay que subir ninguna librería.
> Las llaves están en `config/stripe.php`, que no se sube a GitHub.
> Stripe cambió su API en 2026: `payment_method_types` ahora se llama
> `allowed_payment_method_types`.

El plan de negocios eligió Stripe México como pasarela (3.6 % + $3 por cobro,
más IVA) y promete que "NEXORA nunca ve ni guarda los datos de tu tarjeta".
La forma que cumple esa promesa con menos código es **Stripe Checkout**: el
cliente paga en una página segura de Stripe y regresa a la tienda. La tarjeta
nunca pasa por nuestro servidor.

```
carrito.php → realizarpago.php → [Pagar con tarjeta] → crear_pago.php
   → página de pago de Stripe → pago_exitoso.php (se verifica y se guarda el pedido)
                              → carrito.php (si el cliente cancela)
```

Todo se hace primero en **modo de prueba**: no se cobra dinero real hasta que
se active la cuenta.

---

## 1. Crear la cuenta y obtener las llaves

1. Crea la cuenta en <https://dashboard.stripe.com/register> con el correo del
   negocio y elige **México** como país.
2. Deja activado **Modo de prueba** (interruptor arriba a la derecha).
3. En **Desarrolladores → Claves de API** copia:
   - **Clave publicable** `pk_test_…` (no es secreta).
   - **Clave secreta** `sk_test_…` (**secreta**: quien la tenga puede cobrar y
     reembolsar con tu cuenta).

## 2. Guardar las llaves fuera de GitHub

El repositorio es público: la clave secreta **nunca** se sube. Crea
`config/stripe.php` solo en tu laptop y en InfinityFree:

```php
<?php
// No subir a GitHub. Llaves de PRUEBA; al salir a producción se cambian por las sk_live / pk_live.
define('STRIPE_SECRETA', 'sk_test_PEGA_AQUI_TU_LLAVE');
define('URL_TIENDA', 'https://nexora-mx.page.gd'); // en tu laptop: http://localhost/nexora-store
```

Y crea un archivo `.gitignore` en la raíz del proyecto con:

```
config/stripe.php
CE/
```

> `config/basededatos.php` ya está en git, así que `.gitignore` no lo protege:
> sigue cuidando de no incluirlo en tus commits mientras tenga la contraseña de
> InfinityFree.

## 3. Instalar la librería de Stripe (sin Composer)

InfinityFree no tiene terminal, así que se sube la librería tal cual:

1. Descarga la última versión de **stripe-php** desde
   <https://github.com/stripe/stripe-php/releases> (el archivo *Source code (zip)*).
2. Descomprímela y renombra la carpeta a `stripe-php`.
3. Ponla en la raíz del proyecto (`nexora-store/stripe-php/`) y súbela igual a
   `htdocs/stripe-php/` en InfinityFree.
4. Se carga con `require 'stripe-php/init.php';`.

Necesita las extensiones `curl`, `json`, `mbstring` y `openssl` de PHP. Tu
XAMPP las tiene activas; InfinityFree también.

## 4. Tabla de pedidos

Hoy no existe una tabla de pedidos. Ejecuta esto en phpMyAdmin (en tu base local
y en la de InfinityFree):

```sql
CREATE TABLE IF NOT EXISTS pedidos (
  id            INT AUTO_INCREMENT PRIMARY KEY,
  id_cliente    INT NOT NULL,
  stripe_sesion VARCHAR(255) NOT NULL UNIQUE,   -- evita guardar el mismo pago dos veces
  subtotal      DECIMAL(10,2) NOT NULL,
  descuento     DECIMAL(10,2) NOT NULL,
  envio         DECIMAL(10,2) NOT NULL,
  total         DECIMAL(10,2) NOT NULL,
  estatus       VARCHAR(20)  NOT NULL DEFAULT 'pagado',
  fecha         DATETIME     NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_spanish_ci;

CREATE TABLE IF NOT EXISTS pedido_detalle (
  id          INT AUTO_INCREMENT PRIMARY KEY,
  id_pedido   INT NOT NULL,
  id_producto INT NOT NULL,
  nombre      VARCHAR(200) NOT NULL,
  color       VARCHAR(40)  DEFAULT NULL,
  precio      DECIMAL(10,2) NOT NULL,
  cantidad    INT NOT NULL,
  FOREIGN KEY (id_pedido) REFERENCES pedidos(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_spanish_ci;
```

## 5. Botón de pago en `realizarpago.php`

Sustituye el párrafo que dice *"El cobro con tarjeta por Stripe todavía no está
conectado"* por un formulario:

```php
<form action="crear_pago.php" method="post">
    <button class="boton boton--grande" type="submit">
        <i class="bx bx-lock-alt" aria-hidden="true"></i> Pagar <?php echo dinero($resumen['total']); ?> con tarjeta
    </button>
</form>
```

## 6. `crear_pago.php`: crea la sesión de pago

El precio **siempre** se recalcula en el servidor con `obtenerCarrito()` y
`resumenCarrito()`, las mismas funciones del carrito. Nunca se toma un precio
que venga del navegador.

```php
<?php
require 'config/config.php';
require 'config/basededatos.php';
require 'config/stripe.php';
require 'back/carritoLista.php';
require 'stripe-php/init.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_SESSION['user_cliente'])) {
    header('Location: carrito.php');
    exit;
}

$con     = (new Database())->conectar();
$lista   = obtenerCarrito($con);
$resumen = resumenCarrito($lista);
if (!$lista) {
    header('Location: carrito.php');
    exit;
}

\Stripe\Stripe::setApiKey(STRIPE_SECRETA);

// Stripe trabaja en centavos: $179.00 = 17900.
$partidas = [];
foreach ($lista as $p) {
    $partidas[] = [
        'price_data' => [
            'currency'     => 'mxn',
            'unit_amount'  => (int) round($p['precio_final'] * 100),
            'product_data' => ['name' => $p['nombre'] . ($p['color'] ? ' (' . $p['color'] . ')' : '')],
        ],
        'quantity' => (int) $p['cantidad'],
    ];
}

$sesion = [
    'mode'                 => 'payment',
    'allowed_payment_method_types' => ['card'],
    'line_items'           => $partidas,
    'locale'               => 'es-419',
    'shipping_options'     => [[
        'shipping_rate_data' => [
            'display_name' => 'Estafeta terrestre (3 a 7 días hábiles)',
            'type'         => 'fixed_amount',
            'fixed_amount' => ['amount' => (int) round($resumen['envio'] * 100), 'currency' => 'mxn'],
        ],
    ]],
    'shipping_address_collection' => ['allowed_countries' => ['MX']],
    'phone_number_collection'     => ['enabled' => true],
    'metadata'    => ['id_cliente' => $_SESSION['user_cliente']],
    'success_url' => URL_TIENDA . '/pago_exitoso.php?sesion={CHECKOUT_SESSION_ID}',
    'cancel_url'  => URL_TIENDA . '/carrito.php',
];

// Descuento de 10 % por volumen: se crea un cupón de un solo uso con ese porcentaje.
if ($resumen['descuento'] > 0) {
    $cupon = \Stripe\Coupon::create(['percent_off' => DESC_VOLUMEN, 'duration' => 'once',
                                     'name' => DESC_VOLUMEN . ' % por ' . PIEZAS_VOLUMEN . ' piezas o más']);
    $sesion['discounts'] = [['coupon' => $cupon->id]];
}

try {
    $checkout = \Stripe\Checkout\Session::create($sesion);
} catch (\Stripe\Exception\ApiErrorException $e) {
    error_log('Stripe: ' . $e->getMessage());
    header('Location: realizarpago.php?error=pago');
    exit;
}

header('Location: ' . $checkout->url, true, 303);
```

> El cupón de Stripe descuenta el 10 % de los productos y no toca el envío, igual
> que `resumenCarrito()`, así que el total coincide con el que vio el cliente.

## 7. `pago_exitoso.php`: confirma y guarda el pedido

Stripe regresa al cliente con el id de la sesión. **No basta con que el cliente
llegue a esta página**: se le pregunta a Stripe si el pago está pagado antes de
guardar nada.

```php
<?php
require 'config/config.php';
require 'config/basededatos.php';
require 'config/stripe.php';
require 'back/carritoLista.php';
require 'stripe-php/init.php';

\Stripe\Stripe::setApiKey(STRIPE_SECRETA);
$con = (new Database())->conectar();

$id_sesion = (string) filter_input(INPUT_GET, 'sesion');
try {
    $sesion = \Stripe\Checkout\Session::retrieve($id_sesion);
} catch (\Exception $e) {
    $sesion = null;
}

$pagado = $sesion && $sesion->payment_status === 'paid'
       && (string) $sesion->metadata['id_cliente'] === (string) ($_SESSION['user_cliente'] ?? '');

if ($pagado) {
    $lista   = obtenerCarrito($con);
    $resumen = resumenCarrito($lista);

    // UNIQUE en stripe_sesion: si el cliente recarga la página, no se duplica el pedido.
    $sql = $con->prepare("INSERT IGNORE INTO pedidos (id_cliente, stripe_sesion, subtotal, descuento, envio, total, fecha)
                          VALUES (?, ?, ?, ?, ?, ?, NOW())");
    $sql->execute([$_SESSION['user_cliente'], $id_sesion, $resumen['subtotal'], $resumen['descuento'],
                   $resumen['envio'], $sesion->amount_total / 100]);

    if ($sql->rowCount()) {
        $id_pedido = $con->lastInsertId();
        $det = $con->prepare("INSERT INTO pedido_detalle (id_pedido, id_producto, nombre, color, precio, cantidad)
                              VALUES (?, ?, ?, ?, ?, ?)");
        foreach ($lista as $p) {
            $det->execute([$id_pedido, $p['id'], $p['nombre'], $p['color'], $p['precio_final'], $p['cantidad']]);
        }
    }
    unset($_SESSION['carrito']);   // el carrito se vacía solo después de cobrar
}
$titulo = $pagado ? 'Pago recibido | NEXORA' : 'No pudimos confirmar tu pago | NEXORA';
?>
<!-- Aquí va la página con el mismo <head>, header.php y footer.php que el resto del sitio:
     si $pagado → "Recibimos tu pago. Te confirmamos tu pedido por correo y WhatsApp.";
     si no      → "No pudimos confirmar tu pago" con un botón para volver al carrito. -->
```

## 8. Probar en modo de prueba

Usa las tarjetas de prueba de Stripe con cualquier fecha futura, cualquier CVC
y cualquier código postal:

| Tarjeta | Resultado |
|---|---|
| `4242 4242 4242 4242` | Pago aprobado |
| `4000 0000 0000 9995` | Rechazada por fondos insuficientes |
| `4000 0025 0000 3155` | Pide autenticación 3D Secure |

Revisa:

- [ ] Un carrito de menos de $900 cobra $99 de envío y uno de $900 o más, $0.
- [ ] Con 3 piezas o más aparece el descuento de 10 % y el total coincide con el carrito.
- [ ] Al pagar, aparece el pedido en la tabla `pedidos` y el carrito queda vacío.
- [ ] Recargar `pago_exitoso.php` no duplica el pedido.
- [ ] Cancelar en la página de Stripe regresa al carrito sin cobrar.
- [ ] En el panel de Stripe (**Pagos**) aparece el cobro de prueba.

## 9. Límite de InfinityFree

InfinityFree pone una verificación de navegador delante de todo el sitio. Por
eso **los webhooks de Stripe no llegan**: el aviso automático de pago que Stripe
manda al servidor se queda en esa verificación. Esta guía no depende de
webhooks: confirma el pago en `pago_exitoso.php` preguntándole a Stripe. El
riesgo es que, si el cliente cierra la pestaña justo después de pagar, el pedido
no se guarde en la tabla; el cobro sí queda en el panel de Stripe. Para la
operación real conviene un hosting de pago donde se pueda agregar un webhook
del evento `checkout.session.completed`.

Por la misma razón no se activa OXXO: es un pago diferido y necesita webhook.

## 10. Pasar a cobros reales

1. En Stripe, **Activar cuenta**: datos del titular (persona física con
   actividad empresarial en el RESICO, como dice el plan), RFC, CLABE de la
   cuenta bancaria donde se depositan los pagos e identificación.
2. Cambia en `config/stripe.php` la llave `sk_test_…` por la `sk_live_…`.
3. Haz una compra real pequeña y reembolsala desde el panel para comprobarlo.
4. Quita del sitio el aviso de que el cobro no está conectado y actualiza la
   página de ayuda si cambia algo de los pagos.
