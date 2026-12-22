<?php
 $n1 = 7.5;
 $n2 = 8.2;
 $n3 = 6.0;
 $n4 = 9.5;
 $n5 = 7.8;

 $media = ($n1 + $n2 + $n3 + $n4 + $n5) / 5;
 ?>
 <!DOCTYPE html>
 <html lang="es">
 <head>
 <meta charset="UTF-8">
 <title>Boletín de Calificaciones</title>
 <style>
 table { border-collapse: collapse; width: 320px; font-family: sans-serif; }
 th, td { border: 1px solid #CBD5E1; padding: 8px 12px; }
 th { background: #167D57; color: white; text-align: left; }
 .media-row { background: #E8F5EE; font-weight: bold; }
 </style>
 </head>
 <body>
 <h3>Boletín Oficial de Calificaciones</h3>
 <table>
 <tr><th>Examen</th><th>Nota</th></tr>
 <tr><td>Examen 1</td><td><?= number_format($n1, 2) ?></td></tr>
 <tr><td>Examen 2</td><td><?= number_format($n2, 2) ?></td></tr>
 <tr><td>Examen 3</td><td><?= number_format($n3, 2) ?></td></tr>
 <tr><td>Examen 4</td><td><?= number_format($n4, 2) ?></td></tr>
 <tr><td>Examen 5</td><td><?= number_format($n5, 2) ?></td></tr>
 <tr class="media-row">
 <td>NOTA MEDIA</td>
 <td><?= number_format($media, 2, ',', '.') ?></td>
 </tr>
 </table>
 </body>
 </html>