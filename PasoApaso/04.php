<?php

//declarar e inicializar variables
$alumnos = [];

var_dump($alumnos);  
//salida 1
// C:\laragon\www\PHP\Ejemplos\PasoApaso\04.php:6:
// /array (size=0)
//   empty



//entradas
$alumnos[] = 'Juan';
$alumnos[] = 'María';
$alumnos[] = 'Pedro';
//salida2 
// C:\laragon\www\PHP\Ejemplos\PasoApaso\04.php:18:
// array (size=3)
//   0 => string 'Juan' (length=4)
//   1 => string 'María' (length=5)
//   2 => string 'Pedro' (length=5)

var_dump($alumnos);

//añadir dos nuevos alumnos
//realizo un push (añado al final) directamente

$alumnos[] = 'Ana';
$alumnos[] = 'Luis';


//salida3 
// C:\laragon\www\PHP\Ejemplos\PasoApaso\04.php:27:
// array (size=5)
//   0 => string 'Juan' (length=4)
//   1 => string 'María' (length=5)
//   2 => string 'Pedro' (length=5)
//   3 => string 'Ana' (length=3)
//   4 => string 'Luis' (length=4)

var_dump($alumnos);
//ahora hago un push con array_push
array_push($alumnos, 'Silvia', 'Carlos');
var_dump($alumnos);
$NumeroElementos = array_push($alumnos, 'Silvia', 'Carlos');
echo "Numero de elementos: $NumeroElementos";
echo "<br>";
