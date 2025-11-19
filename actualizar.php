<html>
<head>
<title>Actualizar</title>
<link rel="stylesheet" type="text/css" href="estilos.css">
</head>
<body>

<?php

$conexion=mysqli_connect("localhost","michelle","michelle","escuela") or
    die("Problemas con la conexión");

$registros=mysqli_query($conexion,"select * from alumnos
                        where email='$_REQUEST[mail]'") or
  die("Problemas en el select:".mysqli_error($conexion));

  if ($reg = mysqli_fetch_array($registros))
{
?>
<form action="update.php" method="post">
Ingrese nuevo mail:
<input type="text" name="mailnuevo" value="<?php echo $reg['email'] ?>">
<input type="hidden" name="mailviejo" value="<?php echo $reg['email'] ?>">
<center><input type="submit" value="Modificar"></center>
<?php
}
else
  echo "No existe alumno con dicho mail";
?>
<br>
<center><a href="index.html"><div class="inicio">INICIO</div></a></center>
</form>
</body>
</html>