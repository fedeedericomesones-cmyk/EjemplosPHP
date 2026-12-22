<?php


//declaro e inicializo las variables.

$edad=0;
$edad1=0;

//entradas
$edad = 25;

$edad1 = &$edad;  //asigno la referencia de $edad a $edad1

$edad=26;

echo "edad: $edad, Edad1: $edad1";
echo "edad: {$edad}, Edad1: {$edad1}";
?>

<div>
 edad1: {$edad1};
</div>