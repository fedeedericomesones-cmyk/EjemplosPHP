<?php

//declaro e inicializo la variable
$ciudad='';
$MiCiudad = '';
//entrada de la ciudad

$ciudad='Santander';


//salida
echo "La ciudad es: $ciudad";
echo "<br>";

$ciudad= 'laredo';
echo "La ciudad es: $ciudad<br>";


//alamacenar la ciudad sin perder la ciudad anterior en la variable $ciudad

$MiCiudad = 'Torrelavega';
echo "La ciudad es: $MiCiudad<br>";



// salida 2
?>




<div>
    <ul>
        <li>La ciudad es: <?php echo $ciudad; ?></li>
        <li>La ciudad es: <?php echo $MiCiudad; ?></li>
    </ul>
</div>