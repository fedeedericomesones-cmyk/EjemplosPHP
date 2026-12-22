<?php
const IVA= 21;

$concepto="Curso profesional de PHP";
$precio=240.00;
$unidades=2;

$base=$precio* $unidades;
$importeIva= $base * IVA / 100;
$TOtal=$base+$importeIva;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Factura</h1>
    <table>
        <tr>
            <td>Concepto</td>
            <td>Precio</td>
            <td>Unidades</td>
            <td>Base</td>
            <td>Importe IVA</td>
            <td>Total</td>
        </tr>
        <tr>
            <td><?=$concepto?></td>
            <td><?=$precio?></td>
            <td><?=$unidades?></td>
            <td><?=$base?></td>
            <td><?=$importeIva?></td>
            <td><?=$TOtal?></td>
        </tr>
    </table>
</body>
</html>
