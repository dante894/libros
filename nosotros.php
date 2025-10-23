<?php include 'template/cabecera.php'; ?>

<div class="container py-5">
    <div class="row align-items-start">
        <!-- Columna izquierda: Mapa de ubicación -->
        <div class="col-md-6 mb-4 mb-md-0">
            <h3 class="mb-3">¿Dónde estamos?</h3>
            <div class="ratio ratio-4x3 rounded shadow">
                <!-- Mapa embed responsivo -->
                <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3396.891186222731!2d-60.70710908484439!3d-31.64823098133151!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x95b5a9adc40888e1%3A0xdcba7f100dcb5873!2sSanta%20Fe%2C%20Santa%20Fe%20Province%2C%20Argentina!5e0!3m2!1ses!2sar!4v1667842201079!5m2!1ses!2sar" width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
            </div>
            <p class="mt-2 mb-0"><strong>Dirección:</strong></p>
            <p class="small text-muted">Calle Principal 123, Santa Fe, Argentina</p>
            <p class="mb-0"><strong>Teléfono:</strong></p>
            <p class="small text-muted">+54 9 342 123-4567</p>
        </div>

        <!-- Columna derecha: Misión y redes sociales -->
        <div class="col-md-6">
            <h3 class="mb-3">Nuestra Misión</h3>
            <p>Ofrecer los mejores productos y servicios para el bienestar de nuestra comunidad, promoviendo valores de honestidad, calidad y compromiso social. Trabajamos para generar valor a través de atención personalizada, productos de primera y acciones que fomenten el desarrollo local.</p>

            <div class="card mt-4">
                <div class="card-body">
                    <h5 class="card-title">Contáctanos</h5>
                    <p class="card-text mb-2">Síguenos en nuestras redes sociales o escríbenos un correo. Responderemos a la brevedad.</p>
                    <div class="d-flex gap-3 align-items-center">
                        <a href="https://facebook.com/tuempresa" target="_blank" class="text-decoration-none">
                            <img src="img/facebook.png" alt="Facebook" width="36">
                        </a>
                        <a href="https://instagram.com/tuempresa" target="_blank" class="text-decoration-none">
                            <img src="img/instagram.png" alt="Instagram" width="36">
                        </a>
                        <a href="https://twitter.com/tuempresa" target="_blank" class="text-decoration-none">
                            <img src="img/twitter.png" alt="Twitter" width="36">
                        </a>
                        <a href="mailto:info@tuempresa.com" class="text-decoration-none">
                            <img src="img/mail.png" alt="Email" width="36">
                        </a>
                    </div>

                    <hr>
                    <p class="mb-1"><strong>Horario de atención</strong></p>
                    <p class="small text-muted mb-0">Lunes a Viernes: 9:00 - 18:00</p>
                    <p class="small text-muted">Sábados: 9:00 - 13:00</p>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Enlace secreto para acceder al login de administrador (esquina inferior derecha) -->
<a href="administrador/inicio.php" style="position:fixed;right:8px;bottom:8px;width:28px;height:28px;opacity:0;border-radius:4px;z-index:9999;" aria-hidden="true">&nbsp;</a>

<?php include 'template/pie.php'; ?>