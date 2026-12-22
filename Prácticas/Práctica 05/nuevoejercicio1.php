<?php
const IVA=21;

$concepto= " Curso Profesional de Php";
$precio= 240.00;
$unidades= 2;

$base = $precio * $unidades;
$importeIva = $base * (IVA/100);
$total = $base + $importeIva;


?>
<div class="caja">
    <h3>class=titulo">Factura n.º.2026-045</h3>
    <table ckass?="tabla">
        <tr>
            <th>Concepto</th><th>Detalle</th></tr>
            <tr><td>Curso</td><td>Curso Profesional de Php</td></tr>
            <tr><td>Unidades</td>
                <td class="num">2</td></tr>
            <tr><td>Precio Unitario</td>
                <td class="num">240.00€ </td></tr>
            <tr><td>Base Imponible</td>
                <td class="num">480.00€ </td></tr>
            <tr><td>IVA (21%)</td>
                <td class="num">100.80€ </td></tr>
            <tr><td>Total</td>
                <td class="num">580.80</td></tr>
        
    </table>
</div>
