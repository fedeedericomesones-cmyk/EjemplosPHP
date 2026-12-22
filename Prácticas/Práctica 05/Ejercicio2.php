 <?php
 $lado1 = 18.0; // Base
 $lado2 = 12.0; // Altura

 $area = $lado1 * $lado2;
 $perimetro = 2 * ($lado1 + $lado2);

 echo "<h3>Geometría: Rectángulo</h3>";
 echo "Dimensiones: $lado1 m × $lado2 m<br>";
 echo "Área: <strong>" . number_format($area, 2, ',', '.') . " m²</strong><br>";
 echo "Perímetro: <strong>" . number_format($perimetro, 2, ',', '.') . " m</strong>";
 ?>
