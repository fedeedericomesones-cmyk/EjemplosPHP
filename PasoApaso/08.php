<?php

//declaro e inicializo las variables.

$registro = []; //declaramos la variable ARRAY que contendrá los datos del formulario

if (isset($_GET['boton'])) { //Pregunta si se ha pulsado el botón
//if (isset($_GET['boton'])) {    //var_dump($_GET);       //Pregunta si está vacío
    $registro = $_GET; //asignamos los datos del formulario al array
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <form method="get">
        <div>
            <label for="nombre">Nombre</label>
            <input type="text" name="nombre" id="nombre">
        </div>
        <div>
            <label for="apellido">Apellido</label>
            <input type="text" name="apellido" id="apellido">
        </div>
        <div>
            <button type="submit" name="boton">Enviar</button>
        </div>
    </form>
    <table>
        <tr>
            <th>Nombre</th>
            <th>Apellido</th>
        </tr>
        <tr>
            <?php
            foreach ($registro as $valor) {
                echo "<td>$valor</td>";
            }
            ?>
        </tr>
    </table>
</body>

</html>