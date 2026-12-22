<?php

// Mostrar los numeros del 1 al 1000 en pantala separados por comas
$dias=[
    'Lunes',        
    'Martes',
    'Miercoles',
  ];

foreach ($dias as $indice => $valor) {
    echo "<div>{$dias[$indice]}</div>" ;
}      
?>