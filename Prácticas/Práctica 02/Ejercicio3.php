 <?php
 $ancho = 340;
 $colorFondo = "#E8F5EE";
 $colorBorde = "#167D57";
 $texto = "Este contenedor visual ha sido estilizado dinámicamente mediante
·  variables de PHP.";
 ?>
 <div style="width: <?= $ancho ?>px; background-color: <?= $colorFondo ?>;
  border: 2px solid <?= $colorBorde ?>; padding: 16px; border-radius:
  8px; font-family: Arial, sans-serif">
 <h4 style="margin-top: 0; color: <?= $colorBorde ?>;">Tarjeta con
·  Estilo Dinámico</h4>
 <p><?= $texto ?></p>
 <!-- <sma -->
 </div>