<?php 
	session_start();

	$con = mysqli_connect("localhost", "adm_webgenerator", "webgenerator2024", "webgenerator");
	
	if (isset($_SESSION['usuario_id'])) {
	    header("Location: panel.php");
	}

	$msg = "";

	if (isset($_POST['Registro'])) {

	    $email = $_POST['email'];
	    $pass = $_POST['pass'];
	    $pass2 = $_POST['pass2'];

	    if ($pass !== $pass2) {
	        $msg = "Las contraseñas no coinciden.";
	    } else {
	        $ssql = "SELECT idUsuario FROM usuarios WHERE email='$email'";
	        $res = mysqli_query($con, $ssql);

	        if (mysqli_num_rows($res) > 0) {
	            $msg = "El email ya está registrado.";
	        } else {
	            $ssql = "INSERT INTO usuarios (email, password) VALUES ('$email','$pass')";
	            if (mysqli_query($con, $ssql)) {
	                $msg = "El registro fue exitoso";
	                header("Location: login.php");
	            } else {
	                $msg = "Error al registrar usuario.";
	            }
	        }
	    }
	}
?>

<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Webgenerator</title>
</head>
<body>
	<h1>Registrarte es simple</h1>
	<form action="" method="POST">	
		<input type="email" name="email" placeholder="ejemplo@gmail.com" required>

		<input type="password" name="pass" placeholder="Contraseña" required>

		<input type="password" name="pass2" placeholder="Repite La Contraseña" required>

		<input type="submit" name="Registro" value="Registrarse">
	</form>

	<?php echo $msg; ?>
</body>
</html>