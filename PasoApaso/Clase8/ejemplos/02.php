<?php   
$numero1=0;
$numero2=0;
$salidas='';

$numero1 = 10;
$numero2 = 20;

if ($numero1 == $numero2) {
    $salidas = "El numero 1 vale {$numero1} es igual al numero 2";
} else {
    $salidas = "El numero 1 vale {$numero1} es diferente al numero 2";
}
//include 'views/resultado.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form method="get">
        <div>
            <label for="numero1">Numero 1</label>
            <input type="number" name="numero1">
        </div>
        <div>
            <label for="numero2">Numero 2</label>
            <input type="number" name="numero2">
        </div>
        <input type="submit" value="Enviar">
    </form>
    
</body>
</html>