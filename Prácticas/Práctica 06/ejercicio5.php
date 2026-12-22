<!DOCTYPE html>
<html lang="es">
    <head>
        <meta charset="UTF-8">
        <title> Ejercicio 5 </title>
        <style>
            body{
                font-family: sans-serif;
                background-color: #F4F7F6;
                padding: 24px;
            }
        .caja{
            width: 460px;
            background-color: #FFFFFF;
            border: 2px solid #1F5FAE;
            padding: 16px;
            border-radius: 8px;
            font-family: Arial, sans-serif;
        }
        .titulo { margin-top:0; color:#1F5FAE;  }
        .caja p { margin: 8px; 0;}
        .ok, .error {padding: 8px 12px;
            border-radius: 4px; font-weight: bold;}
        .ok { background-color: #E8F5EE; color: #167D57; border-left: 4px solid #167D57;}
        .error { background-color: #FEF2F2; color: #991B1B; border-left: 4px solid #DC2626;}
        </style>
        </head>
        <body>  
            <div class="caja">
                <h3 class="titulo"><<<  Reparto equitativo  >>> <br></h3>
<?php

    $euros=1000;
    $personas=8;             
                
    if ($personas <= 0) {
        echo "<p>" . "Error: tiene que haber al menos una persona" . "</p>";
        return;
    } else {
        echo "<p>" . "Aquí va el reparto" . "</p>";
    }


$cadaUno = intdiv($euros, $personas);
$sobran = $euros % $personas;
$exacto = $euros / $personas;


echo "<br>" . "Reparto de " . $euros . " € entre " . $personas . " personas." . "<br>";


echo "<br>" . "A cada uno: " . $cadaUno . " € y sobran " . $sobran . " €." . "<br>";
 

echo "<br>" . "Reparto exacto: " . number_format($exacto, 2) . " € por persona.";


?>

            </div>

</body>
</html>


