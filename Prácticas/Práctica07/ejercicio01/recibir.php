<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Recibir GET</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>
    <div class="caja">
        <h3 class="titulo">"Datos Recibidos por GET"</h3>

        <p class="resultado">
          <?php 
            //$GET guarda lo que vieja en la URL
            $nombre = htmlspecialchars($_GET['nombre']); 
            echo "Hola, <strong> $nombre</strong>";
          ?>
        </p>
        <p class="resultado">
          <?php
            $edad = htmlspecialchars($_GET['edad']); 
            echo "tienes $edad años";
          ?>
        </p>
        <p class="Aviso"> Los datos han viajado por la dirección (LA URL).</p>

    </div>

</body>
</html>