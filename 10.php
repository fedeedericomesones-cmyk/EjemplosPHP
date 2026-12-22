<?php
$x = 10;  //asigna
//caomparaciond(var_dump muestra true o false)
var_dump(5 == "5");   //true: igual valor
var_dump(5 === "5");  //false: igual valor y tipo
var_dump(5 != "5");   //false: diferente valor
var_dump(5 !== "5");  //true: diferente valor y tipo
var_dump("45" > "6"); //true
var_dump("45" + "6"); //false

//operadores logicos

var_dump(true && true); //true
var_dump(true && false); //false
var_dump(true || false); //true
var_dump(!true); //false    


$a=10;
// quiero saber si a está entre 20 y 30
$a>=20 and $a<=30;    // false && True
// var_dump(($a+5)>10 && $b);
// var_dump(($a+5)>10 && $b);


//Sb=5;
// si quiero saber que a es menor que 20o mayor que 30
var_dump($a<20 || $a>30);  //true||false   => true

// puedo utilizar el not
var_dump(!  ($a<20 || $a>30));  //false
var_dump( !($a<20 || $a>30)())
var_dump( $a<20 || $a>30));   //


?>