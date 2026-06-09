<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Insertar base de datos</title>
    <link rel="stylesheet" href="Prestamos2.css">
</head>
<body>
<div class="terminal-container">
    <h2>[ERROR]</h2>

    <?php
    // Conectar a la base de datos
    $conexion = mysqli_connect('localhost', 'root', '') 
        or die('<div class="error-container"><div class="error-icon">⚠</div><div class="error-msg">[CRITICAL ERROR]: Problemas en la conexión.</div></div>');

    mysqli_select_db($conexion, 'bd_biblioteca') 
        or die('<div class="error-container"><div class="error-icon">⚠</div><div class="error-msg">[DATABASE ERROR]: Problemas en la selección de la base de datos.</div></div>');

    // Escapar caracteres especiales para evitar inyección SQL
    $id_prestamo = mysqli_real_escape_string($conexion, $_REQUEST['id_prestamo']);
    $tit_libro= mysqli_real_escape_string($conexion, $_REQUEST['tit_libro']);
    $autor= mysqli_real_escape_string($conexion, $_REQUEST['autor']);
    $editorial = mysqli_real_escape_string($conexion, $_REQUEST['editorial']);
    $categoria = mysqli_real_escape_string($conexion, $_REQUEST['categoria']);
    $nom_alumno = mysqli_real_escape_string($conexion, $_REQUEST['nom_alumno']);
    $grupo = mysqli_real_escape_string($conexion, $_REQUEST['grupo']);
    $carrera = mysqli_real_escape_string($conexion, $_REQUEST['carrera']);
    $fecha_prestamo = mysqli_real_escape_string($conexion, $_REQUEST['fecha_prestamo']);
    $fecha_devolucion = mysqli_real_escape_string($conexion, $_REQUEST['fecha_devolucion']);
    $estado = mysqli_real_escape_string($conexion, $_REQUEST['estado']);
    
    

    // Insertar datos
$query = "INSERT INTO pres_libro (id_prestamo, tit_libro, autor, editorial, categoria, nom_alumno, grupo, carrera, fecha_prestamo, fecha_devolucion, estado) 
              VALUES ('$id_prestamo', '$tit_libro', '$autor', '$editorial', '$categoria', '$nom_alumno', '$grupo', '$carrera', '$fecha_prestamo', '$fecha_devolucion', '$estado')"; 
    
    if (mysqli_query($conexion, $query)) {
        // Mensaje de ÉXITO (Verde)
        echo '
        <div class="success-container">
            <div class="success-icon">✓</div>
            <div class="success-title">[REGISTRO EXITOSO]</div>
            <div class="success-msg">EL CONTACTO FUE DADO DE ALTA EN LA BASE DE DATOS.</div>
        </div>';
    } else {
        // Mensaje de ERROR (Rojo)
        echo '
        <div class="error-container">
            <div class="error-icon">⚠</div>
            <div class="error-title">[ERROR DE SISTEMA]</div>
            <div class="error-msg">' . mysqli_error($conexion) . '</div>
        </div>';
    }

    mysqli_close($conexion);
    ?>

    <div class="action-buttons">
        <a href="Prestamos.php" class="btn-action">NUEVO REGISTRO</a>
        <a href="ACT35.html" class="btn-volver">VOLVER AL MENÚ CENTRAL</a>
    </div>
</div>

</body>
</html>