

<?php include './template_admin/cabecera.php'; ?>

        <br><br>
        <div class="container">
                <div class="p-5 mb-4 bg-light rounded-3">
                        <div class="container-fluid py-2">
                                <h1 class="display-5">Bienvenidos al sitio,  <?php echo htmlspecialchars($_SESSION['nombreUsuario']); ?></h1>
                                                                <p class="lead">Aquí encontrarás el administrador de libros.</p>
                                                                <div class="d-flex align-items-center gap-3">
                                                                        <a class="btn btn-primary btn-lg" href="seccion/productos.php" role="button">Administrar</a>
                        </div>
                </div>
        </div>

<?php include './template_admin/pie.php'; ?>