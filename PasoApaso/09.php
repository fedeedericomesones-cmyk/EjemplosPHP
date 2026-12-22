<?php
session_start();  //arrancamos la sesión


//preguntamos si existe la variable contador en la sesión.
if (!isset($_SESSION['contador'])) { // Si no existe la variable ($SESSION['contador']) en la sesión
    $_SESSION['contador'] = 0; // La inicializamos a 0
}

$_SESSION['contador']++; // Incrementamos el contador


if ($_SESSION['contador'] > 10) {
    session_destroy(); // Destruimos la sesión. Sesion abort() es más limpio.
    echo "Has superado el límite de visitas";
} else {
    echo "Has visitado esta página {$_SESSION['contador']} veces";
}