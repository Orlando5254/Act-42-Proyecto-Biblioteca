<html>
<head>
<title>biblioteca</title>
<link rel="stylesheet" href="Prestamos.css">
</head>
<body>
<h1>Prestamos</h1>
<br>
<br>
<br>
<form action="Prestamos2.php" method="post">
Ingrese Id_Prestamos:
<input type="number" name="id_prestamo"><br><br>  
Ingrese titulo del libro:
<input type="text" name="tit_libro"><br><br>
Ingrese autor:
<input type="text" name="autor"><br><br>
Ingrese editorial:
<input type="text" name="editorial"><br><br>
Ingrese categoria:
<input type="text" name="categoria"><br><br>
Ingrese nombre del alumno:
<input type="text" name="nom_alumno"><br><br>
Ingrese grupo:
<input type="text" name="grupo"><br><br>
Ingrese carrera:
<input type="text" name="carrera"><br><br>
Ingrese Fecha del prestamo:
<input type="date" name="fecha_prestamo"><br><br>
Ingrese Fecha de devolucion:
<input type="date" name="fecha_devolucion"><br><br>
Ingrese estado:
<input type="text" name="estado"><br><br>   
<input type="submit" value= "registrar">
<a href="Menu.html"><input type="button" value="Regresar a control de prestamos"></a>

</form>
</body>
</html>