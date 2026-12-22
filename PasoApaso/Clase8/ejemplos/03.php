
<?php
// leo un precio y me debe indicar el descuento a aplicar

// los descuentos son:
// - si el precio es menor de 100, no hay descuento
// - si el precio es mayor o igual de 100 y menor de 200, 10%
// - si el precio es mayor o igual de 200 y menor de 300, 20%
// - si el precio es mayor o igual de 300, 30%

// crear una funcion llamada calcularDescuento que reciba el precio y devuelva el descuento aplicado
//$precio = 150;
//leer un precio

//declare (strict_types=1);

?>


$precio = "";
$numero1 = " ";
$precio = $_GET['$precio'];

if(isset($precio)) {
    $numero1 = $precio;
}



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Calcular Descuento</title>
</head>
<body>
    <h1>Calcular Descuento</h1>
    <form method="get">
        <div>
            <label for="numero1">Numero a introducir</label>
            <input type="number" name="numero1">
        </div>
        
          
        <input type="submit" value="Enviar">
    </form>
    
</body>
</html>

<?php   

function calcularDescuento(Float $precio) {
    if ($precio < 100) {
       echo "No hay descuento<br>";
       return 0;
    } elseif ($precio >= 100 && $precio < 200) {
        echo "del 10%<br>";
        return 10;
    } elseif ($precio >= 200 && $precio < 300) {
        echo " del 20%";
        return 20;
    } else {
        return 30;
    }
}




echo "El descuento aplicado es: " . calcularDescuento($precio) . "%";

?>


