<?php

//if / elseif / else con && y ||
//&& exige las dos condiciones y || se conforma con una. Se ejecuta el primer bloque verdadero. [8] [11]


if($media >= 5 && $examen >= 4) {
$mensaje = "Aprobado";
} 
elseif ($media >= 5) {
$mensaje = "Repetir examen";}
else {
$mensaje = "Suspenso";
}

//switch
//Compara una variable con valores fijos. Cada caso acaba con break . [9]

switch ($plan) {
case "basico":
$cuota = 25;
break;
default:
$cuota = 60;
}


//match · PHP 8.0
//Devuelve un valor, sin break y con comparación estricta. Con match (true) cada brazo es una condición. [10]
//Por valor

$precio = match ($tipo) {
"adulto" => 9.00,
default => 5.50
};


//Por Tramos


$nivel = match (true) {
$media >= 7 => "Notable",
$media >= 5 => "Aprobado",
default => "Suspenso"
};

//Clase elegida por PHP
//PHP decide y el HTML solo pinta. Así se separan la lógica y la vista. [1]


//En PHP
$clase = $descuento > 0 ? "ok" : "aviso";

//En el HTML
<p class="<?= $clase ?>"><?= $mensaje ?></p>



?>
p>