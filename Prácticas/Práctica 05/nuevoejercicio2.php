<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EJERCICIO 2</title>
    <style>
        body {
            font-family: sans-serif;
            background-color: #F4F7F6;
            padding: 24px;
            
        }
        .caja {
            width: 440%;
            background-color: #FFFFFFF;
            border: 2px solid #1F5FAE;
            border-radius: 16px;
            font-family: sans-serif;
            
        }
        .titulo { margin-top: 0; color: #1F5FAE;}
        .Tabla{border-collage:collapse; width: 100%; margin:12px 0;}
        .Tabla th, .tabla td {boder: 1px solid #D5DEE3; padding: 6px 10 px; text-aling; left;}
        .tabla-th {background-color: #1F5FAE; color: #FFFFFF;}
        .tabla td.num { text-align: right;  }
        .ok, .ko, .aviso { padding: 8px 12px; border-radius: 4px; font-weight: bold  ; }
        .ok {color: #156D57  ; blackhground-color: #E8F5EE; border-left: 5px solid #167D57; }
        .ko {color: #B3261E  ; blackhground-color: #FDEcEA; border-left: 5px solid #B3261E; }
        .aviso {color: #8A5A00  ; blackhground-color: #FFF4d6; border-left: 5px solid #B261E; }



    </style>
</head>
<body>
    <div class="caja">
        <h3 class="titulo">Ticket de la Cafetería</h3>
        <table class="Tabla">
                <tr><th>Concepto</th><th>Importe</th></tr> 
                <tr><td>Cafés</td><td class= "num">4 ud.</td></tr>
                <tr><td>Tostadas</td><td class= "num">2 ud.</td></tr>
                 <tr><td>Subtotal</td><td class= "num">10,00 €</td></tr>
                 <tr><td>IVA (10%) </td><td class= "num">1,00 €</td></tr>
                 <tr><td>Total</td><td class= "num">11,00 € ud.</td></tr>
        </table>
        <p class="ok"> Regalo: Un Chupito de la casa </P>  
    </div>
<tbody>
</html>