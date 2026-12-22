<?php
// mostrar 5 cajas con la anchura dada por los siguientes valores del array anchos


// salida
/*
<div style="display: flex; flex-direction: column; gap: 10px;">
    <div style="width: 100px; height: 50px; background-color: black;"></div>
    <div style="width: 200px; height: 50px; background-color: black;"></div>
    <div style="width: 150px; height: 50px; background-color: black;"></div>
    <div style="width: 300px; height: 50px; background-color: black;"></div>
    <div style="width: 250px; height: 50px; background-color: black;"></div>
</div>
*/


$anchos = [
    '100px',
    '200px',
    '150px',
    '300px',
    '250px',
    '120px',
    '180px',
    '220px',
    '160px',
];

const NUMERO = 5;





$salida = '<div style="display: flex; flex-direction: column; gap: 10px;">';
//foreach ($anchos as $ancho) {
//    $salida .= '<div style="width: ' . $ancho . '; height: 50px; background-color: red;"></div>';
//}
for($i = 0; $i <= 5; $i++){
    $salida .= '<div style="width: ' . $anchos[$i] . '; height: 50px; background-color: yellow;"></div>';
}
$salida .= '</div>';



for ($i = 0; $i < NUMERO; $i++) {
    $salida .= '<div style="width: ' . $anchos[$i] . '; height: 50px; background-color: red;"></div>';
}
$salida .= '</div>';

echo $salida;



?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document04.php</title>
</head>
<body>
<div style="display: flex; flex-direction: column; gap: 10px;">
    <div style="width: 100px; height: 50px; background-color: red;"></div>
    <div style="width: 200px; height: 50px; background-color: blue;"></div>
    <div style="width: 150px; height: 50px; background-color: green;"></div>
    <div style="width: 300px; height: 50px; background-color: yellow;"></div>
    <div style="width: 250px; height: 50px; background-color: purple;"></div>
</div>
