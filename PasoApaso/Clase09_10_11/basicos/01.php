<?php
//declarar constantes y variables
const INICIO=1;
const FIN=10;
CONST VALORES=[];


$SALIDA=''; //ES UNA string
$SALIDA1=[];//es un array


//imprimir los numeros del 1 al 10
for ($i = INICIO; $i <= FIN; $i++) {
    echo $i . "<br>";
}   

//imprimir los numeros del 1 al 10 usando un array
foreach (VALORES as $valor) {
    echo $valor . "<br>";
}
//imprimir los numeros del 1 al 10 CON IF
for ($i = INICIO; $i <= FIN; $i++) {
    if ($i == 5) {
        echo "El numero es 5" . "<br>";
    } else {
        echo $i . "<br>";
    }
}

?>

<div>
    <?php echo $SALIDA; ?>
</div>
<div>
    <?php echo implode ('', $SALIDA1); ?>
</div>
</div>
</php

