<?php
 // ==========================================
 // Práctica 04 - Ejercicio 1: Tipos de Datos
 // ==========================================

 $entero = 42;
 $decimal = 19.99;
 $cadena = "2026";
 $booleano = true;
 $nulo = null;

 $variables = [
 'entero' => $entero,
 'decimal' => $decimal,
 'cadena' => $cadena,
 'booleano' => $booleano,
 'nulo' => $nulo
 ];
 ?>
 <!DOCTYPE html>
 <html lang="es">
 <head>
 <meta charset="UTF-8">
 <title>Inspección de Tipos</title>
 <style>
 body { font-family: sans-serif; }
 pre { background: #1E293B; color: #F8FAFC; padding: 12px; border-radius: 6px; }
 </style>
 </head>
 <body>
 <h3>Tipos de Datos en PHP 8</h3>
 <ul>
 <?php foreach ($variables as $nombre => $val): ?>
 <li>Variable <strong>$<?= $nombre ?></strong>: tipo <em><?= gettype($val) ?></em></li>
 <?php endforeach; ?>
 </ul>

 <h4>Inspección Técnica con var_dump():</h4>
 <pre><?php var_dump($variables); ?></pre>
 </body>
 </html>
