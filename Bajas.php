<html>
<head>
    <title>bajas</title>
    <link rel="stylesheet" href="Bajas.css">
    
    <script>
        // Función que intercepta el envío del formulario
        function confirmarBaja(event) {
            // Evitamos que el formulario se envíe de inmediato
            event.preventDefault();
            // Mostramos nuestro panel de emergencia
            document.getElementById('modalEmergencia').style.display = 'flex';
        }

        // Función para cancelar (oculta el panel)
        function abortarOperacion() {
            document.getElementById('modalEmergencia').style.display = 'none';
        }

        // Función para aceptar (envía el formulario al servidor)
        function procederBaja() {
            document.getElementById('formBajas').submit();
        }
    </script>
</head>
<body>

<h1>Bajas de Contactos</h1>    

<form id="formBajas" action="bajas2.php" method="post" onsubmit="confirmarBaja(event)">
    Ingrese el id del prestamo a borrar:
    <input type="number" name="id_prestamo" required>
    <br>
    <input type="submit" value="borrar">
    
    <br><br>
    <a href="Menu.html" style="text-decoration: none;">
        <input type="button"  class="btn-volver" value="REGRESAR A CONTROL ESCOLAR">
    </a>
</form>

<div id="modalEmergencia" class="modal-overlay">
    <div class="modal-box">
        <div class="modal-icon">⚠️</div>
        <h2>[ADVERTENCIA]</h2>
        <p>¿Desea borrar el usuario permanentemente?</p>
        
        <div class="modal-buttons">
            <button type="button" class="btn-cancel" onclick="abortarOperacion()">CANCELAR</button>
            <button type="button" class="btn-confirm" onclick="procederBaja()">ACEPTAR</button>
        </div>
    </div>
</div>

</body>
</html>