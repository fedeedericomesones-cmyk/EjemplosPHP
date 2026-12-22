<?php

//arrays enumerados

$dias=[
    'lunes', 
    'Martes'
];
$meses=array(
    'Enero',
    'Febrero'
    //añadir
);

//añadir elementos

$meses[]='Marzo';

array_push($meses, 'Abril', 'mayo' , 'Junio');

$notas=[
    1=> 'Aprobado',
    2=> 'Suspendido'

];

$notas[3] ='Aprobado';

// testeado el contenido

var_dump('Días', $dias);
var_dump('Meses', $meses);
var_dump('Notas', $notas);


?>
<ul>
    <li>Primera posición en días: <?= $dias[0] ?> </li>
    <li>El elemento que está en la segunda posición en Meses: <?= $meses[1] ?> </li>
    <li>Nota: <?= $notas[2] ?> </li>
</ul>

