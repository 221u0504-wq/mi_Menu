<html>
<head>
<title>Borrar</title>
<link rel="stylesheet" type="text/css" href="estilos.css">
</head>
<body>
<?php
$conexion=mysqli_connect("localhost","michelle","michelle","escuela") or
    die("Problemas con la conexión");

$registros=mysqli_query($conexion, "select codigo from alumnos
                        where email='$_REQUEST[mail]'") or
  die("Problemas en el select:".mysqli_error($conexion));
if ($reg=mysqli_fetch_array($registros))
{
  mysqli_query($conexion,"delete from alumnos where email='$_REQUEST[mail]'") or
    die("Problemas en el select:".mysqli_error($conexion));
  echo "Se efectuó el borrado del alumnos con dicho mail.";
}
else
{
  echo "No existe un alumno con ese mail.";
}
mysqli_close($conexion);
?>
 <a href="index.html">
            <div class="inicio">
                INICIO
            </div>
        </a>
</body>
</html>