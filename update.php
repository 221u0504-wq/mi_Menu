<html>
<head>
<title>Problema</title>
<link rel="stylesheet" type="text/css" href="estilos.css">
</head>
<body>
<form><center>
<?php
$conexion=mysqli_connect("localhost","michelle","michelle","escuela") or
    die("Problemas con la conexión");

mysqli_query($conexion, "update alumnos
                          set email='$_REQUEST[mailnuevo]' 
                        where email='$_REQUEST[mailviejo]'") or
  die("Problemas en el select:".mysqli_error($conexion));
  echo "El mail fue modificado con exito";
?>
<br><br>
 <a href="index.html"><div class="inicio">INICIO</div></a>
</form></center>
</body>
</html>