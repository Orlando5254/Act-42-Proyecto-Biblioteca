<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Confirmación de Baja</title>
    <link rel="stylesheet" href="Bajas2.css">
</head>
<body>

<div class="terminal-container">
<?php

$conexion=mysqli_connect("localhost","root","") 
    or die("<div class='error-msg'>[CRITICAL ERROR]: Problemas en la conexión con el servidor.</div>");
 
mysqli_select_db($conexion,'bd_biblioteca') 
    or die("<div class='error-msg'>[DATABASE ERROR]: Problemas en la selección de la base de datos.</div>");

$id_alumno = $_REQUEST['id_alumno'];

$registros=mysqli_query($conexion,"SELECT id_alumno, nombre, correo, telefono from alumno where id_alumno='$id_alumno'") 
    or die("<div class='error-msg'>[QUERY ERROR]: ".mysqli_error($conexion)."</div>");


if ($reg=mysqli_fetch_array($registros))
{
    mysqli_query($conexion, "DELETE from alumno where id_alumno='$id_alumno'") 
        or die("<div class='error-msg'>[DELETE ERROR]: ".mysqli_error($conexion)."</div>");
  
    // Mensaje de éxito de eliminación (Purga completada)
    echo "<div class='purge-msg'>[ADVERTENCIA]: SE REALIZO EL BORRADO DEL CONTACTO CON ÉXITO.</div>";
}
else
{
    // Mensaje si el usuario no existe
    echo "<div class='error-msg'>[ALERTA]: NO EXISTE UN CONTACTO CON EL ID INGRESADO.</div>";
}

mysqli_close($conexion);
?>

    <br><br>
    <a href="Menu.html" class="btn-back">VOLVER A CONTROL ESCOLAR</a>
</div>

</body>
</html>