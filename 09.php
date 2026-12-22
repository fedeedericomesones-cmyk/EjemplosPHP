<?php
if (!isset($_GET['enviar'])) {
        header('location: 08.php');
    exit;
    }

$nombre = $_GET['nombre'];
$Poblacion = $_GET['Poblacion'];
$edad = $_GET['Edad'];

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ejercicio 9 datos recibidos</title>
    <link rel="stylesheet" href="09.css">
</head>

<body>
    <div class="card">
        <h1>
            Datos Recibidos
        </h1>

        <p
            class="subtitle"> Informacion procesada desde el formulario 08.php
        </p>


        <ul
            class="data-list li">
            <li>

                <span class="label">Nombre Completo:</span>
                <span class="value"> <?= $nombre ?></span>
            </li>

            <li>
                <span class="label">Población:</span>
                <span class="value"> <?= $Poblacion ?></span>
            </li>

            <li>
                <span class="label">Edad:</span>
                <span class="value"> <?= $edad ?></span>
            </li>
        </ul>

    </div>

</body>

</html>