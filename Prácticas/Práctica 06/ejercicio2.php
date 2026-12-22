 <?php 
 $ancho=9;
 $alto=12;
 $radio=5;

 //Area del rectángulo
 $areaRect= $ancho* $alto;
 
 //Perimetro del rectángulo
 $perimetro= 2 * ($ancho + $alto);
 
 //Diagonal del rectángulo
 $diagonal= sqrt($ancho**2 + $alto**2);
 
 //Area del circulo
 $areaCirculo= round(M_PI * $radio**2, 2);
 
 //Longitud de la circunferencia
 $longitud= round(2 * M_PI * $radio, 2);
 

 ?> 
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ejercicio 2</title>
    <link rel="stylesheet" href="ejercicio2.css">
</head>
<body>
    <div class="caja">
        <h2 class="titulo">Figuras: rectángulo y círculo</h2>
        <table class="tabla">
            <tr>
                <th>Dato    </th>
                <th>Valor</th>
            </tr>
            <tr>
                <td>Ancho del rectángulo</td>
                <td class="num">6cm</td>
            </tr>
            <tr>
                <td>Alto del rectángulo</td>
                <td class="num">8 cm</td>
            </tr>
            <tr>
                <td>Radio del Círulo</td>
               <td class="num">5 cm</td>
            </tr>
            <tr>
                <td>Área del rectángulo</td>
                <td class="num">48 cm²</td>
            </tr>
            <tr>
                <td>Perímetro del rectángulo</td>
                <td class="num">28 cm</td>
            </tr>
            <tr>
                <td>Diagonal  del rectángulo</td>
                <td class="num">10 cm</td>
            </tr>
            <tr>
                <td>Área del círculo</td>
                <td class="num">78.54 cm²</td>
            </tr>
            <tr>
                <td>Longitud de la circunferencia</td>
                <td class="num">31.42 cm</td>
            </tr>
        </table>
    </div>
</body>
</html>
 
 
 
 
