<?php
$a=16;
$b=4;
?> 
<!doctype html>
<html lang="es">
 
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ejercicio 1</title>
</head>
<style>
body {
    font-family:sans-serif;
    background-color: #F4F7D57;
    padding: 24px;
}

<body>
</body>
</html>
.caja{
    width: 300px;
    background-color: #ffffff;
    padding: 16px;
    border-radius: 10px;
    border: 2px solid #167D57;
    font-family: sans-serif;
}
        .titulo {margin-top: 0; color: #167D57  ;}
        .tabla {border-collapse: collapse; width:25%; margin:12px 0;   }
        .Tabla th, .tabla td {boder: 1px solid #D5DEE3; padding: 6px 10 px; text-aling; left;}
        .tabla th {background-color: #167D57; color: #FFFFFF;}
        .tabla td.num { text-align: right;  }
</style>
</head>
    <body>
        
            <div class="caja">
    <h3 class="titulo">Operaciones Aritméticas (a=<?= $a ?>, b=<?= $b ?>) </h3>
    <table class="tabla">

       <th>Operación</th><th>Resultado</th></tr>
            <tr><td>Suma (a + b)</td><td class="num"> <?= $a + $b ?></td></tr>
            <tr><td>Resta (a - b)</td><td class="num"> <?= $a - $b ?></td></tr>
            <tr><td>Mutipplicación (a * b)</td>
                <td class="num"> <?= $a * $b ?></td></tr>
            <tr><td>División (a / b)</td>
                <td class="num">  <?= $a / $b ?></td></tr>
            <tr><td>Base Resto (a % b)</td>
                <td class="num"> <?= $a % $b ?></td></tr>
            <tr><td>Valor Absoluto |b - a|</td>
                <td class="num"> <?= abs($b - $a) ?></td></tr>
            <tr><td>Raiz Cuadrada de (Va)</td>
                <td class="num"> <?= sqrt($a) ?></td></tr>
                <tr><td>Potencia (a^b)</td>
                <td class="num"> <?= number_format($a ** $b, 0, ',', '.') ?></td></tr>

    </table>
</div>


</body>
</html>