<?php
//introducir dos numeros e indicar cual de ellos es mayor
$numero1=0;
$numero2=0;
$salidas='';

$numero1 = 10;
$numero2 = 20;

if ($numero1 > $numero2) {
    $salidas = "El numero 1 vale {$numero1} es mayor";
} else {
    $salidas = "El numero 2 vale {$numero2} es mayor";
}
include 'views/resultado.php';
?>  