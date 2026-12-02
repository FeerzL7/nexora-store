<?php
/**
 * Ayuda, términos y aviso de privacidad.
 * El estudio técnico (Unidad 3, tablas 25 y 27) obliga a publicar en el sitio
 * el procedimiento de cambios, los términos antes de pagar y el aviso de
 * privacidad integral. Todo sale de la política de precios y del plan de negocios.
 */
require 'config/config.php';
require 'config/basededatos.php';
require 'back/carritoLista.php';

$titulo      = 'Ayuda, términos y privacidad | NEXORA';
$descripcion = 'Envíos, cambios, promociones, términos y aviso de privacidad de NEXORA.';
?>
<!DOCTYPE html>
<html lang="es">

<head><?php include 'back/cabeza.php'; ?></head>

<body>
    <?php include 'header.php'; ?>

    <main class="pagina contenedor ayuda">
        <h1 class="pagina__titulo">Ayuda</h1>

        <nav class="ayuda__indice" aria-label="Temas de ayuda">
            <a href="#envios">Envíos</a>
            <a href="#cambios">Cambios</a>
            <a href="#tallas">Tallas</a>
            <a href="#promociones">Promociones</a>
            <a href="#pago">Pago</a>
            <a href="#terminos">Términos</a>
            <a href="#privacidad">Privacidad</a>
        </nav>

        <section class="ayuda__tema" id="envios">
            <h2>Envíos y entregas</h2>
            <p>Enviamos a todo México por Estafeta terrestre. Tu pedido llega en <strong>3 a 7 días hábiles</strong>, según tu zona.</p>
            <p>El envío es <strong>gratis en pedidos de <?php echo dinero(ENVIO_GRATIS); ?> o más</strong> en productos, antes de descuentos. Si tu pedido no llega a ese monto, el envío cuesta <?php echo dinero(COSTO_ENVIO); ?> y lo ves en el carrito antes de pagar.</p>
            <p>Empacamos desde Nueva Rosita, Coahuila, y llevamos los paquetes a la paquetería dos veces por semana. Antes de empacar revisamos cada pieza: costuras, broches y etiqueta.</p>
        </section>

        <section class="ayuda__tema" id="cambios">
            <h2>Cambios y devoluciones</h2>
            <p>Tienes <strong>30 días</strong> desde que recibes tu pedido para cambiar la talla o devolver la pieza, sin costo.</p>
            <ol>
                <li>Escríbenos por WhatsApp o redes con tu número de pedido y la pieza que quieres cambiar o devolver.</li>
                <li>Te enviamos la guía para que la regreses. La pieza debe venir sin uso y con su etiqueta.</li>
                <li>Al recibirla te mandamos la nueva talla o te reembolsamos el importe.</li>
            </ol>
            <p>Las mismas instrucciones vienen en la tarjeta que acompaña tu paquete.</p>
        </section>

        <section class="ayuda__tema" id="tallas">
            <h2>Asesoría de talla</h2>
            <p>Comprar ropa sin probártela da miedo: por eso una persona del equipo te ayuda. Escríbenos por WhatsApp antes de comprar y te pasamos las medidas reales de la pieza y cómo combinarla.</p>
            <p>El vestido navideño es de temporada y se surte en lotes pequeños: pregúntanos si hay tu talla antes de pedirlo. Los pantalones vienen en tallas numéricas (0 a 13 en dama y 28 a 38 en caballero); si dudas entre dos, te pasamos las medidas.</p>
        </section>

        <section class="ayuda__tema" id="promociones">
            <h2>Promociones</h2>
            <ul>
                <li><strong>15 % en tu primer pedido</strong>, durante los primeros seis meses de NEXORA. Te lo aplicamos al confirmar tu pedido.</li>
                <li><strong><?php echo DESC_VOLUMEN; ?> % desde <?php echo PIEZAS_VOLUMEN; ?> piezas</strong> en el mismo pedido. El carrito lo aplica solo.</li>
                <li><strong>10 % para estudiantes</strong> con credencial vigente. Muéstranosla por WhatsApp al confirmar tu pedido.</li>
            </ul>
            <p>Los descuentos <strong>no se acumulan</strong>: si te tocan dos, te aplicamos el que más te convenga. Ningún descuento pasa del 20 %.</p>
        </section>

        <section class="ayuda__tema" id="pago">
            <h2>Pago</h2>
            <p>Pagas con tarjeta de crédito o débito a través de Stripe. NEXORA nunca ve ni guarda los datos de tu tarjeta. Todos los precios incluyen IVA.</p>
        </section>

        <section class="ayuda__tema" id="terminos">
            <h2>Términos y condiciones</h2>
            <ul>
                <li>Los precios publicados incluyen IVA y se mantienen fijos durante la temporada (tres meses).</li>
                <li>El costo de envío se muestra en el carrito antes de pagar.</li>
                <li>Al pagar recibes la confirmación de tu pedido por correo y WhatsApp.</li>
                <li>Si una pieza se agota después de que pagaste, te avisamos y te reembolsamos de inmediato.</li>
                <li>Los cambios y devoluciones siguen el procedimiento de <a href="#cambios">esta página</a>.</li>
                <li>Atendemos quejas y dudas por WhatsApp y redes de lunes a sábado, de 10:00 a 20:00, y buscamos responder en menos de dos horas.</li>
            </ul>
        </section>

        <section class="ayuda__tema" id="privacidad">
            <h2>Aviso de privacidad</h2>
            <p><strong>Responsable.</strong> NEXORA, con domicilio en Nueva Rosita, San Juan de Sabinas, Coahuila, es responsable de tus datos personales conforme a la Ley Federal de Protección de Datos Personales en Posesión de los Particulares.</p>
            <p><strong>Datos que recabamos.</strong> Nombre, correo, teléfono, domicilio de entrega y talla preferida. No recabamos datos de tu tarjeta: el pago lo procesa Stripe.</p>
            <p><strong>Para qué los usamos.</strong> Para procesar y enviar tu pedido y atender cambios y devoluciones. Solo con tu consentimiento te enviaremos promociones.</p>
            <p><strong>Cómo los cuidamos.</strong> Se guardan en la base de datos del sitio, con contraseñas cifradas y conexión segura, y solo acceden las áreas de atención al cliente y logística. No compartimos listas de clientes con nadie.</p>
            <p><strong>Tus derechos.</strong> Puedes pedir acceder, rectificar, cancelar u oponerte al uso de tus datos (derechos ARCO). Escríbenos por nuestros canales de atención; verificaremos tu identidad y te responderemos dentro de los plazos que fija la ley.</p>
        </section>
    </main>

    <?php include 'footer.php'; ?>
    <script src="<?php echo recurso('js/script.js'); ?>"></script>
</body>

</html>
