<?php
// arrancar sesion
session_start();

function dd(mixed $dato): void ;{ //creo dd porque lo voy a utilizar mucho  
    var_dump($dato);   //mixed puede ser un array un entero un string etc.
    exit;
}
function encode(mixed $dato): string {  //compruebo la limpieza de caracteres muchas veces y 
    return trim(htmlspecialchars($dato  ?? '')); //creo encode porque lo voy a utilizar mucho
    exit;

}


// declaro e inicializo variable
$registros = [];
 // almacena los datos del formulario
 //variables de sesión para contador y registro

if (isset(!$_SESSION['registros'])) {// si no existe la sesion registros 
    $_SESSION['registros'] = [];
}

if (isset($_GET['guardar'])) {// comprobar si existe el boton y tengo algo de informaciñon. 
    $registros  = $_GET;
    $nombre = encode ($_GET['nombre'] ?? '');//limpia de caracteres especiales y raros
    $edad = encode ($_GET['edad'] ?? '');// para evitar problemas de inyección SQL
    $correo = encode ($_GET['correo'] ?? '');//y TRIM me quita la espacios en blanco  por delante y por detrás.
                                                // y si exite Nombre edad o correo, 
                                                // coge el valor que tengan y sino vacio.

    $_SESSION['contador'] = $contador + 1;
    $_SESSION['registros'][] = [   //añado el registro al array y puedo añadir un dato detrás de otro.
        'nombre' => $nombre,       //añado el nombre al array
        'edad' => $edad,           //añado la edad al array
        'correo' => $correo        //añado el correo al array. Sin los corchetes solo añadiria un dato
                                    //y  solo quedaría el último dato.
    ];
}

else if (isset($_SESSION['limpiar'])) { //accion limpiar
    $_SESSION['registros'] = [];    
}
    
    
dd($nombre);
dd($edad);
dd($correo);

if (isset($_SESSION['contador'])) {
    $contador = $_SESSION['contador'];
} else {
    $contador = 0;
}
if (!empty($registros)) {
    $vista = "10formulario.php";
} else {
    $vista = "10listar.php";

}

// Crear un boton para comprobar y añadir los datos
if (isset($_GET['botonañadir'])) {
    $registros  = $_GET;
    
}elseif (isset($_GET['botonborrar'])) {
    // Crear un boton para borrar los datos inrtroducidos
    $_SESSION['contador'] = 0;
}
    $vista = "10formulario.php";







?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <?php
    include $vista;
    ?>

</body>


</html>