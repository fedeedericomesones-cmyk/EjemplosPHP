<?php
// crear una salida como la siguiente
// *
// **
// ***
// ****
// *****

// como dato tendremos el numero de filas
$filas = 5;
$simbolo = '*';
for ($i = 1; $i <= $filas; $i++) {
    for ($j = 1; $j <= $i; $j++) {
        echo $simbolo;
    }
   echo '<br>';
}
 echo '<br>';

//hacer con while
$filas = 5;
$simbolo = '*';
$i = 1;
while ($i <= $filas) {
    $j = 1;
    while ($j <= $i) {
        echo $simbolo;
        $j++;
    }
    echo '<br>';
    $i++;
}


//hacerlo con array_map sin str_repeat
$filas = 5;
$simbolo = '*';

function generarLinea($i, $simbolo) {
    $linea = '';
    for ($j = -1; $j < $i; $j++) {
        $linea .= $simbolo;
    }
    return $linea;
}
 echo '<br>';

$filas = 5;
$simbolo = '*';
$cont=0;
for($cont=0; $cont<$filas; $cont++) {
    echo generarLinea($cont, $simbolo) . '<br>';

}
 



// $filas = 5;
// $simbolo = '*';
// $lineas = [];
// for ($i = 1; $i <= $filas; $i++) {
//     $lineas[] = str_repeat($simbolo, $i);
// }
// echo implode('<br>', $lineas);
//echo '<br>';


$filas = 5;
$simbolo = '*';
$lineas = array_map(function($i) use ($simbolo) {
    return str_repeat($simbolo, $i);
}, range(0, $filas));
echo implode('<br>', $lineas);
echo '<br>';