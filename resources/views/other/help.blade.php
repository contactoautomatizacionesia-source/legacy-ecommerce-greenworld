@extends('layouts.app')

@section('content')
    <div class="container-fluid">
        <div class="row justify-content-center">
            <div class="col-md-12 p-0 text-sm text-muted">
                @include('components.viewHeader')

                <section class="ab-about-section position-relative z-1 overflow-hidden mb-10">
                    <div class="container">
                        <div class="row g-5 g-xl-4 bg-white rounded shadow py-3 mx-1">
                            <div class="col-xl-3">
                                <div class="ab-left">
                                    <img src="assets/img/about/recentpost.png" alt="image" class="img-fluid mb-20">
                                    <div class="text-end">
                                        <div class="ab-quote p-4 text-start">
                                            <h4 class="mb-0 fw-normal text-white">
                                                “{{ trans($locale . '.slogan') }}” <br>
                                                <span class="fs-md fw-medium position-relative">Mundoenverde</span>
                                            </h4>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-xl-9">
                                <style>
                                    .bee-row,
                                    .bee-row-content {
                                        position: relative
                                    }

                                    .bee-row-1,
                                    .bee-row-1 .bee-row-content,
                                    .bee-row-2,
                                    .bee-row-2 .bee-row-content {
                                        background-repeat: no-repeat
                                    }

                                    body {
                                        background-color: #ffffff;
                                        color: #000000;
                                        font-family: Arial, Helvetica, sans-serif
                                    }

                                    * {
                                        box-sizing: border-box
                                    }

                                    body,
                                    h2,
                                    p {
                                        margin: 0
                                    }

                                    .bee-row-content {
                                        max-width: 1280px;
                                        margin: 0 auto;
                                        display: flex
                                    }

                                    .bee-row-content .bee-col-w12 {
                                        flex-basis: 100%
                                    }

                                    .bee-row-1 .bee-col-1 .bee-block-1 h2,
                                    .bee-row-1 .bee-col-1 .bee-block-2,
                                    .bee-row-2 .bee-col-1 .bee-block-1 {
                                        direction: ltr;
                                        font-family: Montserrat, "Trebuchet MS", "Lucida Grande", "Lucida Sans Unicode", "Lucida Sans", Tahoma, sans-serif;
                                        line-height: 120%
                                    }

                                    .bee-paragraph {
                                        overflow-wrap: anywhere
                                    }

                                    @media (max-width:768px) {
                                        .bee-row-content:not(.no_stack) {
                                            display: block
                                        }
                                    }

                                    .bee-row-1 .bee-row-content {
                                        color: #000000
                                    }

                                    .bee-row-1 .bee-col-1,
                                    .bee-row-2 .bee-col-1 {
                                        padding-bottom: 5px;
                                        padding-top: 5px
                                    }

                                    .bee-row-1 .bee-col-1 .bee-block-1 {
                                        padding: 10px;
                                        text-align: center;
                                        width: 100%
                                    }

                                    .bee-row-1 .bee-col-1 .bee-block-2 {
                                        padding: 10px;
                                        color: #191d28;
                                        font-size: 16px;
                                        font-weight: 500;
                                        letter-spacing: 0;
                                        text-align: center
                                    }

                                    .bee-row-2 .bee-row-content {
                                        border-radius: 0;
                                        color: #000000
                                    }

                                    .bee-row-2 .bee-col-1 .bee-block-1 {
                                        padding: 10px;
                                        color: #101112;
                                        font-size: 16px;
                                        font-weight: 500;
                                        letter-spacing: 0;
                                        text-align: left
                                    }

                                    .bee-row-1 .bee-col-1 .bee-block-2 a,
                                    .bee-row-2 .bee-col-1 .bee-block-1 a {
                                        color: #6eb356
                                    }

                                    .bee-row-1 .bee-col-1 .bee-block-2 p:not(:last-child),
                                    .bee-row-2 .bee-col-1 .bee-block-1 p:not(:last-child) {
                                        margin-bottom: 16px
                                    }

                                    .bee-row-1 .bee-col-1 .bee-block-1 h2 {
                                        color: #191d28;
                                        font-size: 30px;
                                        font-weight: 700;
                                        letter-spacing: normal;
                                        text-align: center
                                    }
                                </style>
                                <div class="bee-page-container">
                                    <div class="bee-row bee-row-1">
                                        <div class="bee-row-content">
                                            <div class="bee-col bee-col-1 bee-col-w12">
                                                <div class="bee-block bee-block-1 bee-heading">
                                                    <h2><span class="tinyMce-placeholder">Bienvenido a la Sección de Ayuda
                                                            de Mundo en <span style="color: #6eb356;">verde 📣</span></span>
                                                    </h2>
                                                </div>
                                                <div class="bee-block bee-block-2 bee-paragraph">
                                                    <p><span style="color: #191d28;"><strong>¿Necesitas ayuda? Estás en el
                                                                lugar correcto. </strong></span></p>
                                                    <p>Encuentra respuestas, obtén soluciones y explora los recursos que
                                                        hemos preparado para que tu experiencia con nosotros sea lo más
                                                        fluida posible.</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="bee-row bee-row-2">
                                        <div class="bee-row-content">
                                            <div class="bee-col bee-col-1 bee-col-w12">
                                                <div class="bee-block bee-block-1 bee-paragraph">
                                                    <p><strong>¿Qué es mi cuenta?</strong></p>
                                                    <p>Tu cuenta es tu área personal en la que podrás consultar todos los
                                                        pedidos efectuados, así como realizar
                                                        compras.<br /><strong><br />¿Cómo me puedo
                                                            registrar?<br /></strong>En la parte superior derecha de nuestra
                                                        web, verás un apartado con el icono "<strong><span
                                                                style="color: #191d28;"><a
                                                                    href='<a href="https://www.flaticon.es/iconos-gratis/persona" title="persona iconos">Persona iconos creados por inkubators - Flaticon</a>'
                                                                    rel="noopener"
                                                                    style="text-decoration: underline; color: #191d28;"
                                                                    target="_blank">mi cuenta</a></span>"</strong>  . Ahí
                                                        deberás introducir un correo electrónico y una contraseña...¡Así de
                                                        fácil!<strong><br /><br />¿Cómo accedo a mi cuenta?<br /></strong>En
                                                        la parte superior derecha de nuestra web, verás un apartado con el
                                                        icono “<span style="color: #191d28;"><strong>mi
                                                                cuenta</strong></span>", introduciendo tu correo electrónico
                                                        como usuario y la contraseña, podrás acceder a tu área de cliente.
                                                    </p>
                                                    <p><strong>¿Cómo puedo restablecer mi contraseña?</strong><br />Si has
                                                        olvidado tu contraseña, visita la página de <span
                                                            style="color: #191d28;"><a href="https://Verdeyvida.com/signin"
                                                                rel="noopener"
                                                                style="text-decoration: underline; color: #191d28;"
                                                                target="_blank"><strong>inicio de sesión o mi
                                                                    cuenta</strong></a></span> y selecciona <span
                                                            style="color: #191d28;">"<strong>Has olvidado tu
                                                                contraseña</strong>"</span>. Sigue las instrucciones para
                                                        recibir un enlace de restablecimiento.</p>
                                                    <p><strong>¿Cómo puedo actualizar mi perfil?</strong><br />Inicia <span
                                                            style="color: #191d28;"><a href="https://Verdeyvida.com/signin"
                                                                rel="noopener"
                                                                style="text-decoration: underline; color: #191d28;"
                                                                target="_blank"><strong>sesión en tu
                                                                    cuenta</strong></a>,</span> ve a la sección '<span
                                                            style="color: #191d28;"><strong>Mi Perfil</strong>'</span>, y
                                                        allí podrás editar tu información personal como tu dirección de
                                                        correo electrónico, número de teléfono y contraseña.</p>
                                                    <p><strong>¿Dónde puedo ver mis transacciones
                                                            pasadas?</strong><br />Todas tus transacciones pueden ser
                                                        visualizadas en la sección '<span
                                                            style="color: #191d28;"><strong>Historial de
                                                                Pedidos</strong></span>' una vez que hayas iniciado
                                                        <strong><span style="color: #191d28;">sesión en tu
                                                                cuenta</span>.</strong></p>
                                                    <p><strong>¿Cómo puedo salir de mi cuenta?</strong><br />Para salir de
                                                        la cuenta, tienes que ir al apartado "<span
                                                            style="color: #191d28;"><strong>salir</strong></span>". Este
                                                        apartado lo verás en la parte superior derecha de nuestra página
                                                        web.<br /><br /><strong>¿Al registrarme en la página, recibiré
                                                            comunicaciones vía e-mail?</strong><br />Sí, al registrarte en
                                                        nuestra página, tienes la opción de suscribirte a la newsletter. Por
                                                        ello, te avisaremos al e-mail de todas las ofertas y promociones
                                                        disponibles</p>
                                                    <p><br /><strong>¿Cómo puedo darme de baja de la suscripción a la
                                                            newsletter?</strong><br />Cuando recibas un e-mail, en la parte
                                                        inferior encontrarás un enlace para poder darte de baja, haces clic
                                                        en el enlace y sigues las instrucciones<br /><br /><strong>REALIZAR
                                                            PEDIDOS</strong><br /><strong>¿Cómo puedo ver los productos que
                                                            tenéis en la web?</strong><br />Dentro de nuestra página web,
                                                        hay distintas categorías en las que se organizan todos los
                                                        productos. Puedes buscarlos según la categoría en la que estés
                                                        interesado o, bien, introduciendo el nombre del producto en el área
                                                        de búsqueda (en la parte superior central de la
                                                        página).<br /><br /><br /><strong>¿Cómo puedo saber las
                                                            características de un producto?</strong><br />Accediendo a la
                                                        ficha del producto puedes consultar todas las características y el
                                                        precio de cada artículo.<br />En el caso de no encontrar una
                                                        información específica, nos la puedes solicitar. Para ello, nos
                                                        envías un email al correo <span
                                                            style="color: #191d28;"><strong>info@Verdeyvida.com</strong></span>
                                                        o a través del <span style="color: #6eb356;"></span><strong><span
                                                                style="color: #191d28;"><a
                                                                    href="https://Verdeyvida.com/contact" rel="noopener"
                                                                    style="text-decoration: underline; color: #191d28;"
                                                                    target="_blank">formulario de contacto, que encontrarás
                                                                    en el pie de la
                                                                    página</a></span><br /></strong><br /><br /><strong>¿Cómo
                                                            sé si un producto está disponible?</strong><br />En la
                                                        información de cada uno de los productos puedes ver si los tenemos
                                                        en stock o, si por lo contrarío se trata de un artículo que tenemos
                                                        que solicitar. En ambas situaciones, te aparecerá la fecha de
                                                        entrega calculada en base a la disponibilidad del
                                                        producto.<br /><br /><br />En caso de <strong>no disponer del
                                                            producto después de haberse realizado el pedido</strong> te
                                                        informaremos bien por <strong>correo electrónico o bien por teléfono
                                                            y te ofreceremos varias opciones para
                                                            solventarlo.</strong><br /><br /><br /><strong>¿Puedo adquirir
                                                            algún producto que no está en la web?</strong><br />Si estás
                                                        interesado en un producto que no tenemos en nuestro catálogo, puedes
                                                        ponerte en contacto con nosotros a través del correo electrónico
                                                        <strong>info@Verdeyvida.com</strong> y solicitárnoslo. Nosotros lo
                                                        tramitaremos con el fabricante y te daremos una respuesta lo antes
                                                        posible indicándote toda la información sobre este
                                                        artículo.<br /><br /><strong>¿Cómo se efectúan los
                                                            pedidos?</strong><br />Para realizar un pedido, debes añadir
                                                        todos los productos en los que estés interesado al <strong>carrito
                                                            de la compra</strong>. Una vez los hayas añadido, debes ir a la
                                                        cesta de la compra (es el icono en forma de bolsa que hay al lado de
                                                        mi cuenta) y seguir los pasos para poder formalizar el
                                                        pedido.<br /><br /><strong>Una vez que he hecho el pedido, ¿puedo
                                                            quitar/añadir algún producto o cancelar el
                                                            pedido?</strong><br />Una vez tramitado el pedido, si todavía no
                                                        lo hemos enviado, puedes ponerte en contacto con nosotros mediante
                                                        el <strong>número</strong> <strong>+34 931 35 40 15 </strong>o al
                                                        email <strong>info@Verdeyvida.com</strong> y realizaremos la
                                                        gestión.<br /><br /><strong>¿Cómo puedo hacer el seguimiento de mi
                                                            envío?</strong><br />Para saber el estado en el que se encuentra
                                                        tu pedido, debes acceder a <strong>mi cuenta </strong>apartado
                                                        pedidos. Deberás introducir el número del pedido y te facilitaremos
                                                        la información de la entrega</p>
                                                    <p><strong>¿Cómo puedo obtener factura del pedido?</strong><br />No
                                                        adjuntamos la factura con el pedido. Puedes descargarla o incluir
                                                        datos de empresa, una vez te haya llegado el pedido, desde tu cuenta
                                                        en el apartado "mis
                                                        pedidos"<br /><br /><strong>PAGO</strong><br /><strong>¿Cómo puedo
                                                            pagar mis pedidos?</strong><br />Para realizar el pago de tu
                                                        pedido, lo puedes hacer mediante tarjeta de crédito, PayPal,
                                                        transferencia bancaria o contra-reembolso.<br /><br /><strong>¿Cómo
                                                            funciona el pago con tarjeta de crédito?</strong><br />Si eliges
                                                        pagar con tarjeta de crédito, podrás realizar el pago con total
                                                        tranquilidad y de manera totalmente segura a través de nuestra web.
                                                        La información necesaria para tramitar el pago es la
                                                        siguiente:<br /><br />Número de tarjeta<br />Titular de la
                                                        tarjeta<br />Fecha de caducidad<br />CVV (Código de seguridad que
                                                        aparece en la parte trasera de la tarjeta)</p>
                                                    <p><strong>¿Cómo funciona el pago por transferencia?</strong><br />Si
                                                        has escogido transferencia bancaria como método de pago, al
                                                        finalizar la solicitud del pedido recibirás un correo electrónico
                                                        con el importe total del pedido y el número de cuenta para realizar
                                                        la transferencia. <br />En la transferencia <strong>deberás indicar
                                                            como concepto el número de pedido</strong> que viene en el
                                                        correo electrónico de solicitud de pedido.</p>
                                                    <p><strong>¿Tengo que pagar algo al transportista?</strong><br />No
                                                        tienes que pagarle nada al transportista, a no ser que hayas
                                                        escogido el pago contra-reembolso<br /><br /><strong>Tengo un código
                                                            descuento, ¿Cómo puedo aplicarlo?</strong><br />En la cesta de
                                                        la compra vas a ver un recuadro que dice "<strong>Ingrese su código
                                                            de cupón" </strong>lo ingresas y haces clic en <strong>aplicar
                                                            cupón</strong>, si el cupón cumple con los requisitos de la
                                                        promoción inmediatamente te quedara descontado en el total del
                                                        pedido</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>

            </div>
        </div>
    </div>
@endsection
