<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Ejercicio 8</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #F4F7F6;
            margin: 24px;
        }
        caja {
            width: 440px;
            background-color: #FFFFFF;
            border: 2px solid #1F5FAE;
            border-radius: 8px;
            padding: 16px;
            font-family: Arial, sans-serif; 
            text-align: center;
          }
        .titulo {margin-top: 0; color: #1F5FAE;
        .tabla {border-collapse: collapse; width:100%; margin:12px 0;   }
        .Tabla th, .tabla td {boder: 1px solid #D5DEE3; padding: 6px 10 px; text-aling; left;}
        .tabla th {background-color: #1F5FAE; color: #FFFFFF;}
        .tabla td.num { text-align: right;  }
        .ok, .ko, .aviso { padding: 8px 12px; border-radius: 4px; font-weight: bold  ; }
        .ok {color: #167D57  ; blackhground-color: #E8F5EE; border-left: 5px solid #167D57; }
        .ko {color: #B3261E  ; blackhground-color: #FDEcEA; border-left: 5px solid #BA5A00; }
        .avviso {color:##BA5A00; blackhground-color: #Fff4D6; border-left: 5px solid #B26A00;}    
        
        
        </style>
</head>
<body> 
        <div class="caja">
        <h3 class="titulo">Boletín de Evaluación</h3>
        <table class="tabla">
            <tr>
                <th>Dato</th>
                <th>Valor</th>
            </tr>
            <tr>
                <td>Alumno</td>
                <td>Carlos Pérez</td>
            </tr>
            <tr>
                <td>Módulo</td>
                <td> Bases de Datos</td>
            </tr>
            <tr>
                <td>Examen (50 %)</td>
                <td class="num">4,5</td>
            </tr>
            <tr>
                <td>Práticas (30 %)</td>
                <td class="num">6,0</td>
            </tr>
            <tr>
                <td>Trabajo (20 %)</td>
                <td class="num">7,0</td>
            </tr>
            <tr>
                <td>Nota Media</td>
                <td class="num">5,45</td>
            </tr>
        </table>
        <p class="ok">Aprobado</p>
        </div>
    
</body>
</html>
