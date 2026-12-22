<?php
$alumno = "Laura García";
$rol = "Alumno";
$matriculaActiva = true;
$pagoAlDia = false;

$permisos = match ($rol) {
    "alumno" => "Ver temario y entregar prácticas",
    "profesor" => "Ver entregar y calificar",
    "admin" => "Acceso total",
    default => "Sin permisos"
};
if ($matriculaActiva && $pagoAlDia) {
    $clase = "ok";
    $mensaje = "Acceso concedido";
} elseif ($matriculaActiva) {
    $clase = "Aviso";
    $mensaje = "Acceso limitado; falta regularizar el pago ";}
    else {
        $clase = "ko";
        $mensaje = "Acceso denegado: matrícula inactiva";
    }

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ejercicio 4</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            padding: 24px;
            background-color: #F4F7F6  ;
        }
        .caja {
            width: 440px;
            background-color: #FFFFFF;
            padding: 16px;
            border-radius: 8px;
            border: 2px solid #1F5FAE;
            margin: 20px 0;
            font-family: Arial, sans-serif;

        }
        .titulo {margin-top:0; color:#1F5FAE;}
        .tabla {border-collapse: collapse; width:100%; margin:12px 0;   }
        .Tabla th, .tabla td {boder: 1px solid #D5DEE3; padding: 6px 10 px; text-aling; left;}
        .tabla th {background-color: #1F5FAE; color: #FFFFFF;}
        .tabla td.num { text-align: right;  }
        .ok, .ko, .aviso { padding: 8px 12px; border-radius: 4px; font-weight: bold  ; }
        .ok {color: #156D57  ; blackhground-color: #E8F5EE; border-left: 5px solid #167D57; }
        .ko {color: #B3261E  ; blackhground-color: #FDEcEA; border-left: 5px solid #B3261E; }
        .aviso {color: #8A5A00  ; blackhground-color: #FFF4d6; border-left: 5px solid #B26A00; }

                  
    </style>
</head>
<body>
    <div class="caja">
        <h3 class="titulo">Acceso a la plataforma</h3>
        <table class="tabla">
            <tr>
                <th>Dato</th>
                <th>Valor</th>
            </tr>
            <tr>
                <th>Alumno</th>
                <td><?= $alumno ?></td>
            </tr>
            <tr>
                <th>Rol</th>
                <td><?= $rol ?></td>
            </tr>
            <tr>
                <th>Permisos</th>
                <td><?= $permisos ?></td>
            </tr>
            <tr>
                <th>Matrícula</th>
                <td><?= $matriculaActiva ? "Activa" : "Inactiva" ?></td>
            </tr>
            <tr>
                <th>Pago</th>
                <td><?= $pagoAlDia ? "Al Día" : "Pendiente" ?></td>
            </tr>
        </table>
        <p class="<?= $clase ?>"><?= $mensaje ?></p>
    </div>
</body>
</html>



