 <?php
 const IVA = 0.10; // IVA reducido al 10%
 $precio = 240.0;

 $precioIva = $precio * IVA;
 $precioFinal = $precio + $precioIva;
 ?>
 <!DOCTYPE html>
 <html lang="es">
 <head>
 <meta charset="UTF-8">
 <title>Desglose de Factura</title>
 </head>
 <body>
 <h3>Desglose Comercial</h3>
 <ul>
 <li><strong>Base imponible:</strong> <?= number_format($precio, 2, ',', '.') ?> €</li>
 <li><strong>Tipo impositivo (IVA):</strong> <?= (IVA * 100) ?> %</li>
 <li><strong>Cuota de IVA:</strong> <?= number_format($precioIva, 2, ',', '.') ?> €</li>
 <li><strong>TOTAL FACTURA:</strong> <?= number_format($precioFinal, 2, ',', '.') ?> €</li>
 </ul>
 </body>
 </html>
