<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ejercicio 4</title>
    <link rel="stylesheet" href="ejercicio4.css">
</head>
<body>
    <div class="caja">
        <h3 class="titulo">División Segura</h3>

        <?php   
        $dividendo=50;
        $divisor=7;
        $decimal = 0;
        $cociente = intdiv(50, 7);
        $resto = 50 % 7; 
        

        if ($divisor===0){
        echo "<p class='error'>División entre cero no permitida.</p>"; 
        } else {
            $cociente = intdiv($dividendo, $divisor);
            $resto = $dividendo % $divisor;
            $decimal = $dividendo / $divisor;

            echo "<p>División: $dividendo / $divisor</p>";
            echo "<p>Cociente Entero: $cociente | resto: $resto </p>";
            echo "<p class='ok'> Resultado Decimal: "
              . number_format($decimal, 2, ',', '.') . "</p>";
        }
        ?>                
    </div>
</body>
</html>