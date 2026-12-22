<?php
//crea una conexión para hablar con el servidor
$conexion = mysqli_connect('localhost', 'root','', 'curso_web' );
// para cambiar a base de datos activa...
mysqli_select_db($conexion  , 'curso_web');

//LA CONSULTA EMPIEZA ASÍ


$consulta= 'select * from alumnos';  //seleccionas la conexión. Pidiendo la consultacomo texto
$resultado = mysqli_query($conexion, $consulta);  //pidiendo la conexión. Ejecutar la consulta.
//obteniendo todos los registros
$alumnos = mysqli_fetch_all($resultado, MYSQLI_ASSOC);  
///el objeto $alumnos ahora no existe. se da en un fichero SQL 
// luego tenemos que saber su  ubicación para acceder a él.

