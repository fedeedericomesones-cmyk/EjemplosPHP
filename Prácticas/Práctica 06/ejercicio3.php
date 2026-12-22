<?php
$capitalInicial = 1000.00;
$interesAnual = 3.5;
$anos = 10;
$capitalFinal = $capitalInicial * pow((1 + $interesAnual / 100), $anos);
$interesesGanados = $capitalFinal - $capitalInicial;
$rentabilidad = round(($interesesGanados / $capitalInicial) * 100, 2);
?> 

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Ejercicio 3</title>
    <link rel="stylesheet" href="ejercicio3.css">
    <style>
        body {
            .titulo{color: #1F5FAE;}
            .caja border-color: #1F5FAE;
        }
    </style>
</head>
<body>
    <div class="caja">
        <h3 class="titulo">Interés Compuesto</h3>
        <table class="tabla">
            <tr><th>Concepto</th><th>Valor</th></tr>
            <tr><td>Capital Inicial</td><td class="num"><?php echo number_format($capitalInicial, 2, ',', '.'); ?>€</td></tr>
            <tr><td>Interés Anual</td><td class="num"><?php echo $interesAnual; ?>%</td></tr>
            <tr><td>Años</td><td class="num"><?php echo $anos; ?></td></tr>
            <tr><td>Capital Final</td><td class="num"><?php echo number_format($capitalFinal, 2, ',', '.'); ?>€</td></tr>
            <tr><td>Intereses Ganados</td><td class="num"><?php echo number_format($interesesGanados, 2, ',', '.'); ?>€</td></tr>
            <tr><td>Rentabilidad Anual</td><td class="num"><?php echo $rentabilidad; ?>%</td></tr>
        </table>
        
</div>
    </body>
    </html>