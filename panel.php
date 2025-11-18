<?php
	session_start(); 

	$con = mysqli_connect("localhost", "adm_webgenerator", "webgenerator2024", "webgenerator");


	if (!isset($_SESSION['usuario_id'])) {
	    header("Location: login.php");
	}

	$idUsuario = $_SESSION['usuario_id'];
	$emailUsuario = $_SESSION['usuario_email'];

	$msg = "";
	//esto es crea la web
	if (isset($_GET['web']) && isset($_GET['nameWeb'])) {
	    $nombre = $_GET['nameWeb'];
	    $dominio = $idUsuario . $nombre;

	    $ssql = "SELECT idWeb FROM webs WHERE dominio='$dominio'";
	    $res = mysqli_query($con, $ssql);	

	    if (mysqli_num_rows($res) > 0) {
	        $msg = "Ya existe una web con ese nombre.";
	    } else {
	        $ssql = "INSERT INTO webs (idUsuario, dominio) VALUES ('$idUsuario', '$dominio')";
	        if (mysqli_query($con, $ssql)) {
	            shell_exec("../wix.sh $dominio");
	            shell_exec("chmod 757 $dominio");
	           	$msg = "carpeta creada";
	        }
	    }
	}

	//lista las webs
	if ($emailUsuario === "admin@server.com") {
	    $ssql = "SELECT * FROM webs";
	} else {
	    $ssql = "SELECT * FROM webs WHERE idUsuario='$idUsuario'";
	}
	$res = mysqli_query($con, $ssql);
	$webs = [];
	while ($filas = mysqli_fetch_assoc($res)) {
	    $webs[] = $filas;
	}

	//eliminar 
	if (isset($_GET['accion']) && $_GET['accion'] === "eliminar") {
    $dominio = $_GET['dominio'];
    shell_exec("rm -rf webgenerator/$dominio");
    $ssql = "DELETE FROM webs WHERE dominio='$dominio'";
    if(mysqli_query($con, $ssql)){
    	$msg = "{$dominio} web eliminada";
    }else{
    	$msg = "error ala elimar la web";
    }

}
?>
<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Bienvenido a tu panel</title>
</head>
<body>
	<h1>Bienvenido a tu panel</h1>
	<a href="./logout.php">Cerrar sesion de <?php echo $idUsuario ?></a>

	<form action="" method="GET">
		<input type="text" name="nameWeb" placeholder="nombre de la web">
		<input type="submit" name="web" value="Crear web">
	</form>
<?php echo $msg ?>
<?php foreach ($webs as $w): ?>
    <li>
        <a href="<?= $w['dominio'] ?>/index.php"><?= $w['dominio'] ?></a>
        <a href="" download="<?= $w['dominio'] ?>.zip">Descargar web</a>
        <a href="panel.php?accion=eliminar&dominio=<?= $w['dominio'] ?>">Eliminar</a>
    </li>
<?php endforeach; ?>

</body>
</html>	