<?php
 // ==========================================
 // Práctica 05 - Ejercicio 1: Triángulo
 // ==========================================

 $base = 14.0;
 $altura = 9.5;

 $area = ($base * $altura) / 2;

 echo "<h3>Geometría: Área del Triángulo</h3>";
 echo "Base: $base cm<br>";
 echo "Altura: $altura cm<br>";
 echo "<strong>Área calculada: " . number_format($area, 2, ',', '.') . " cm²</strong>";
 ?>
