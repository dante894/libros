<?php
session_start();
$archivoHash = __DIR__ . '/config/admin_key.hash';
$mensaje = '';
$autenticado = false;
$nombreUsuario = '';
$usuario = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
	$usuario = isset($_POST['usuario']) ? trim($_POST['usuario']) : '';
	$contrasenia = isset($_POST['contrasenia']) ? trim($_POST['contrasenia']) : '';
	$hashGuardado = trim(file_get_contents($archivoHash));
	



// ✅ Verificar usuario y contraseña 
	if ($usuario == 'admin' && password_verify($contrasenia, $hashGuardado)) {
    	$autenticado = true;
    	$nombreUsuario = 'Administrador';
	}

	if ($autenticado) {
   	 	$_SESSION['usuario'] = $usuario;
    	$_SESSION['nombreUsuario'] = $nombreUsuario;
    	header("Location: index.php");
    	exit;
	} else {
    	$mensaje = "Usuario o contraseña incorrectos.";
	}
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Login Administrador</title>
	<link rel="stylesheet" href="../css/bootstrap.min.css">
</head>
<br><br><br><br>
<body class="bg-light">
	<div class="container">
		<div class="row justify-content-center mt-5">
			<div class="col-md-4">
				<div class="card">
					<div class="card-header bg-primary text-white text-center">
						<h4>Iniciar sesión</h4>
					</div>
					<div class="card-body">
						<?php if($mensaje) { ?>
							<div class="alert alert-danger" role="alert">
								<?php echo $mensaje; ?>
							</div>
						<?php } ?>
						<form method="POST">
							<div class="mb-3">
								<label for="usuario" class="form-label">Usuario</label>
								<input type="text" class="form-control" id="usuario" name="usuario" required autofocus>
							</div>
							<div class="mb-3">
								<label for="contrasenia" class="form-label">Contraseña</label>
								<input type="password" class="form-control" id="contrasenia" name="contrasenia" required>
							</div>
							<div class="d-grid">
								<button type="submit" class="btn btn-primary">Entrar</button>
							</div>
						</form>
					</div>
				</div>
			</div>
		</div>
	</div>
	<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
