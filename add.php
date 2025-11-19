<html>
<head>
<title>Agregar</title>
<link rel="stylesheet" type="text/css" href="estilos.css">
</head>

	<body>

		<center>
		<form>
			<?php
			$conexion=mysqli_connect("localhost","michelle","michelle","escuela") or  die("Problemas 606 con la conexión");

			mysqli_query($conexion,"insert into alumnos(nombre,email,codigocurso) values 
								('$_REQUEST[nombre]','$_REQUEST[mail]',$_REQUEST[codigocurso])")
			or die("Problemas en el select".mysqli_error($conexion));

			mysqli_close($conexion);

			echo "El alumno fue dado de alta.";
			?>

			
		<br>
		<br>		
			<a href="index.html">
					<div class="inicio">
						Inicio
					</div>
				</a>
		
		</form>
		 


		</center>
	</body>
</html>





