
<?php include '../template_admin/cabecera.php'; ?>

<?php
// Valores por defecto para el formulario
$txtID = isset($_POST['txtID']) ? intval($_POST['txtID']) : 0;
$txtNombre = isset($_POST['txtNombre']) ? trim($_POST['txtNombre']) : '';
$txtImagen = '';

// Conexión a la base de datos.
include '../config/db.php';

// Acción (verificamos si existe)
$accion = isset($_POST['accion']) ? $_POST['accion'] : '';

if ($accion) {
    switch ($accion) {
        case 'agregar':
            // Manejo de imagen
            if (isset($_FILES['txtImagen']) && $_FILES['txtImagen']['tmp_name'] != '') {
                $nombreImagen = time() . '_' . basename($_FILES['txtImagen']['name']);
                $rutaDestino = __DIR__ . '/../../img/' . $nombreImagen; // ruta absoluta segura
                if (move_uploaded_file($_FILES['txtImagen']['tmp_name'], $rutaDestino)) {
                    $txtImagen = $nombreImagen;
                } else {
                    $txtImagen = '';
                }
            }

            $sentencia = $conexion->prepare("INSERT INTO libros (nombre, imagen) VALUES (:nombre, :imagen)");
            $sentencia->bindParam(':nombre', $txtNombre);
            $sentencia->bindParam(':imagen', $txtImagen);
            $sentencia->execute();
            header('Location: productos.php');
            exit;
            break;

        case 'modificar':
            // Actualizar nombre e imagen opcionalmente
            // Primero obtener la imagen actual
            $sent = $conexion->prepare('SELECT imagen FROM libros WHERE id = :id');
            $sent->bindParam(':id', $txtID, PDO::PARAM_INT);
            $sent->execute();
            $registro = $sent->fetch(PDO::FETCH_ASSOC);
            $imagenActual = $registro ? $registro['imagen'] : '';

            $nuevaImagen = $imagenActual;
            if (isset($_FILES['txtImagen']) && $_FILES['txtImagen']['tmp_name'] != '') {
                $nombreImagen = time() . '_' . basename($_FILES['txtImagen']['name']);
                $rutaDestino = __DIR__ . '/../../img/' . $nombreImagen;
                if (move_uploaded_file($_FILES['txtImagen']['tmp_name'], $rutaDestino)) {
                    $nuevaImagen = $nombreImagen;
                    // eliminar anterior
                    if ($imagenActual && file_exists(__DIR__ . '/../../img/' . $imagenActual)) {
                        unlink(__DIR__ . '/../../img/' . $imagenActual);
                    }
                }
            }

            $upd = $conexion->prepare('UPDATE libros SET nombre = :nombre, imagen = :imagen WHERE id = :id');
            $upd->bindParam(':nombre', $txtNombre);
            $upd->bindParam(':imagen', $nuevaImagen);
            $upd->bindParam(':id', $txtID, PDO::PARAM_INT);
            $upd->execute();
            header('Location: productos.php');
            exit;
            break;

        case 'eliminar':
            // eliminar registro e imagen
            $idEliminar = isset($_POST['txtID']) ? intval($_POST['txtID']) : 0;
            if ($idEliminar) {
                $sel = $conexion->prepare('SELECT imagen FROM libros WHERE id = :id');
                $sel->bindParam(':id', $idEliminar, PDO::PARAM_INT);
                $sel->execute();
                $reg = $sel->fetch(PDO::FETCH_ASSOC);
                if ($reg && $reg['imagen'] && file_exists(__DIR__ . '/../../img/' . $reg['imagen'])) {
                    unlink(__DIR__ . '/../../img/' . $reg['imagen']);
                }
                $del = $conexion->prepare('DELETE FROM libros WHERE id = :id');
                $del->bindParam(':id', $idEliminar, PDO::PARAM_INT);
                $del->execute();
            }
            header('Location: productos.php');
            exit;
            break;

        case 'seleccionar':
            $idSeleccion = isset($_POST['txtID']) ? intval($_POST['txtID']) : 0;
            if ($idSeleccion) {
                $sel = $conexion->prepare('SELECT * FROM libros WHERE id = :id');
                $sel->bindParam(':id', $idSeleccion, PDO::PARAM_INT);
                $sel->execute();
                $fila = $sel->fetch(PDO::FETCH_ASSOC);
                if ($fila) {
                    $txtID = $fila['id'];
                    $txtNombre = $fila['nombre'];
                    $txtImagen = $fila['imagen'];
                }
            }
            break;
    }
}

// Obtener listado de libros
$listaLibros = [];
$stmt = $conexion->prepare('SELECT * FROM libros');
$stmt->execute();
$listaLibros = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="col-md-5">
    <!-- Formulario agregar/modificar productos -->
    <div class="card">
        <div class="card-header">
            Datos del producto
        </div>

        <div class="card-body">

            <form method="POST" enctype="multipart/form-data">
                <div class="form-group mb-2">
                    <label for="txtID">ID del producto</label>
                    <input type="text" required readonly class="form-control" id="txtID" name="txtID" value="<?php echo htmlspecialchars($txtID); ?>">
                </div>

                <div class="form-group mb-2">
                    <label for="txtNombre">Nombre del producto</label>
                    <input type="text" required class="form-control" id="txtNombre" name="txtNombre" value="<?php echo htmlspecialchars($txtNombre); ?>" required>
                </div>

                <div class="form-group mb-2">
                    <label for="txtImagen">Imagen</label>
                    <input type="file"  class="form-control" id="txtImagen" name="txtImagen">
                    <?php if ($txtImagen) { ?>
                        <br>
                        <img src="../../img/<?php echo htmlspecialchars($txtImagen); ?>" alt="Imagen" width="120">
                        <input type="hidden" name="imagenActual" value="<?php echo htmlspecialchars($txtImagen); ?>">
                    <?php } ?>
                </div>

                <div class="btn-group" role="group" aria-label="">
                    <button type="submit" name="accion" <?php echo ($accion == 'seleccionar') ? 'disabled' : ''; ?> value="agregar" class="btn btn-success">Agregar</button>
                    <button type="submit" name="accion" <?php echo ($accion != 'seleccionar') ? 'disabled' : ''; ?> value="modificar" class="btn btn-warning">Modificar</button>
                    <button type="submit" name="accion" <?php echo ($accion != 'seleccionar') ? 'disabled' : ''; ?> value="eliminar" class="btn btn-danger">Eliminar</button>
                    <button type="submit" name="accion" <?php echo ($accion != 'seleccionar') ? 'disabled' : ''; ?> value="seleccionar" class="btn btn-info">Seleccionar</button>
                </div>
            </form>

        </div>
    </div>

</div>

<div class="col-md-7">
    <table class="table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Imagen</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($listaLibros as $libro) { ?>
                <tr>
                    <td><?php echo $libro['id']; ?></td>
                    <td><?php echo htmlspecialchars($libro['nombre']); ?></td>
                    <td>
                        <?php if ($libro['imagen']) {
                            $rutaImg = __DIR__ . '/../../img/' . $libro['imagen'];
                            $urlImg = '../../img/' . $libro['imagen'];
                            if (file_exists($rutaImg)) { ?>
                                <img src="<?php echo $urlImg; ?>" alt="<?php echo htmlspecialchars($libro['nombre']); ?>" width="100">
                            <?php } else { ?>
                                <div class="text-danger">Imagen no encontrada:<br><small><?php echo htmlspecialchars($urlImg); ?></small></div>
                            <?php }
                        } ?>
                    </td>
                    <td>
                        <form method="post" style="display:inline-block;">
                            <input type="hidden" name="txtID" value="<?php echo $libro['id']; ?>">
                            <button type="submit" name="accion" value="seleccionar" class="btn btn-primary btn-sm">Seleccionar</button>
                        </form>
                    </td>
                </tr>
            <?php } ?>
        </tbody>
    </table>
</div>

<?php include '../template_admin/pie.php'; ?>