<?php
// mostrar 5 cajas con la anchura dada por los siguientes valores del array anchos y los colores 
// cogerlos del array colores

// salida
/*
<div style="display: flex; flex-direction: column; gap: 10px;">
    <div style="width: 100px; height: 50px; background-color: red;"></div>
    <div style="width: 200px; height: 50px; background-color: blue;"></div>
    <div style="width: 150px; height: 50px; background-color: green;"></div>
    <div style="width: 300px; height: 50px; background-color: yellow;"></div>
    <div style="width: 250px; height: 50px; background-color: purple;"></div>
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

$colores = [
    'red',
    'blue',
    'green',
    'yellow',
    'purple',
    'orange',
    'pink',
    'brown',
    'gray',
];

const NUMERO = 5;

$salida = '<div style="display: flex; flex-direction: column; gap: 20px;">';
for ($i = 0; $i < NUMERO; $i++) {
    $salida .= '<div style="width: ' . $anchos[$i] . '; height: 50px; background-color: ' . $colores[$i] . ';"></div>';
}
$salida .= '</div>';


for ($i = 0; $i < NUMERO; $i++) {
echo $salida;
echo "<pre>";
echo print_r(array_slice($anchos, 0, 5));
echo "</pre>";
echo "<pre>";
echo print_r(array_slice($colores, 0, 5));
echo "</pre>";
echo '<div style="width: ' . $anchos[$i] . '; height: 50px; background-color: ' . $colores[$i] . ';"></div>';
}

//hacer la salida con $anchos y $colores con array_slice
for ($i = 0; $i < NUMERO; $i++) {
$anchosSlice = array_slice($anchos, 0, 5);
$coloresSlice = array_slice($colores, 0, 5);
echo "<pre>";
echo print_r($anchosSlice);
echo "</pre>";
echo "<pre>";
echo print_r($coloresSlice);
echo "</pre>";
echo '<div style="width: ' . $anchosSlice[$i] . '; height: 50px; background-color: ' . $coloresSlice[$i] . ';"></div>';
}


