<?php
	session_start(); 
	
	$con = mysqli_connect("localhost", "adm_webgenerator", "webgenerator2024", "webgenerator");

	if (isset($_SESSION['usuario_id'])) {
	    header("Location: panel.php");
	}

	$msg = "";

	if (isset($_POST['login'])) {
	    $email = $_POST['email'];
	    $password = $_POST['pass'];

	    $ssql = "SELECT * FROM usuarios WHERE email='$email'";
	    $res = mysqli_query($con, $ssql);

	    if ($user = mysqli_fetch_assoc($res)) {
	        if ($password === $user['password']) {
	            $_SESSION['usuario_id'] = $user['idUsuario'];
	            $_SESSION['usuario_email'] = $user['email'];
	            header("Location: panel.php");
	        } else {
	            $msg = "Contraseña incorrecta.";
	        }
	    } else {
	        $msg = "Email no registrado.";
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
	<h1>WebGenerator  Eduardo Seib</h1>
	<form action="" method="POST">	
		<input type="email" name="email" placeholder="ejemplo@gmail.com" required>

		<input type="password" name="pass" placeholder="Contraseña" required>

		<input type="submit" name="login" value="Iniciar Sesion">
	</form>
	<a href="./register.php">No tienes una cuentas? Registrate</a>

	<?php echo $msg; ?>
</body>
</html>