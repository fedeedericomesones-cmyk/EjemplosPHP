<?php

$datos = [
    [
        'nombre' => 'Lucia',
        'curso' => 'PHP',
        'nota' => 8,
        'aprobado' => true,
        'comentario' => 'Excelente trabajo'

    ],
    [
        'nombre' => 'Juan',
        'curso' => 'PHP',
        'nota' => 7,
        'aprobado' => false,
        'comentario' => 'Necesita mejorar'
    ],
    [
        'nombre' => 'Maria',
        'curso' => 'PHP',
        'nota' => 9,
        'aprobado' => true,
        'comentario' => 'Sobresaliente'
    ]
];

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        table {
            border-collapse: collapse;
            width: 100%;
            margin: 20px auto;
        }

        th,
        td {
            border: 1px solid black;
            padding: 8px;
        }
    </style>
</head>

<body>
    <table>
        <thead>
            
        </thead>
        <tbody>
            <?php
            // Mostrar encabezados del primero al último.
            foreach ($datos[0] as $clave => $valor) {
             
                echo "<th>$clave</th>";
               
            }
           foreach ($datos as $registro) {
               echo "<tr>";
                foreach ($registro as $valor) {

                    // Si es un booleano, mostrar Sí o No
                    if (is_bool($valor)) {
                        $valor = $valor ? 'v' : 'x';
                    }
                    echo "<td>$valor</td>";
                }
               echo "</tr>";
           }
            ?>
        </tbody>
    </table>
</body>

</html>