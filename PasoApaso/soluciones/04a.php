<?php

//inicializp

$alumnos=[];

//entradas

//arrays asociativos

$alumnos['Ana'] = 'rojo';
$alumnos['Luis'] = 'verde';
$alumnos['Pedro'] = 'azul';

var_dump($alumnos);

//introduzco dos alumnos mas
array_push($alumnos, 'Maria', 'Juan');

var_dump($alumnos);


// array_push($alumnos,
//     'Pedro', 'Ana');
//     //te añade otro elemento en el siguiente elemento libre.
//     var_dump($alumnos);

// $alumnos = array_merge($alumnos, ['Pedro', 'Ana']);
//   //te añade otro elemento en el siguiente elemento libre.
//     var_dump($alumnos);

// var_dump($alumnos);

//iontroducir dos alumnos mas seguidos con los tres puntitos ...
$alumnos1[] = 'Alumnos';
array_push($alumnos1, 'Maria', 'Juan');[...Alumnos, 'negro'];
var_dump($alumnos1);


?>
