<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ejercicio 6</title>
    <link rel="stylesheet" href="ejercicio6.css">
    <style>
        body {
            .titulo { color: #526b8a;}
            .caja { border-color: #1F5FAE;}
                
    </style>
</head>
<body>
    <div class="caja">
        <h1 class="titulo"></h1>
        <p>CALCULADORA DE TIEMPO<br></p>

<?php
        $segundos = 3725;
        echo "<br>"."Total: " . $segundos . " segundos<br>";
         // error si segundos es menor que cero   
        if ($segundos < 0) {
            echo "Error: los segundos no pueden ser negativos";
        }   else {  
            $horas = intdiv($segundos, 3600);
            $minutos = intdiv($segundos % 3600, 60);
            $segundos = $segundos % 60;
        }

        // Mostrar el resultado

        echo "<br>" . "Equivale a :" . $horas . " h ";
        echo $minutos . " Min ";
        echo $segundos . " Seg ";
        
?>
    </div>
</body>
</html>