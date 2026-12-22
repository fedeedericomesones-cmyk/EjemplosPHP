<?php
 $precioTexto = "149.95 euros";

 $precioFloat = (float)$precioTexto;
 $precioEntero = (int)$precioTexto;

 echo "Cadena original: '$precioTexto'<br>";
 echo "Casting a float: <strong>" . number_format($precioFloat, 2) . "</strong> (tipo: " . gettype($precioFloat) . ")<br>";
 echo "Casting a entero: <strong>$precioEntero</strong> (tipo: " . gettype($precioEntero) . ")<br>";
10 ?>
