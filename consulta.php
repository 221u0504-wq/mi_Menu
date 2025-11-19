<html>
<head>
<title>Consulta</title>

<link rel="stylesheet" type="text/css" href="estilos.css">

</head>
<body>
<form>
<center><?php
$conexion=mysqli_connect("localhost","michelle","michelle","escuela") or
    die("Problemas con la conexión");

$registros=mysqli_query($conexion,"select codigo,nombre, codigocurso
                        from alumnos where email='$_REQUEST[mail]'") or
  die("Problemas en el select:".mysqli_error($conexion));

if ($reg=mysqli_fetch_array($registros))
{
  echo "Nombre:".$reg['nombre']."<br>";
  echo "Curso:";
  switch ($reg['codigocurso']) {
    case 1:echo "PHP";
           break;
    case 2:echo "ASP";
           break;
    case 3:echo "JSP";
           break;
  }
}
else
{
  echo "No existe un alumno con ese mail.";
}
mysqli_close($conexion);
?>
</center>
<br><br>
 <center><a href="index.html"><div class="inicio">INICIO</div></a></center></form>
</body>
</html>