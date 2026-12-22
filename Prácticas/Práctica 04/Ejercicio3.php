<?php
 const ROL_ADMIN = "Administrador";
 const ROL_ALUMNO = "Estudiante";
 const ROL_PROFESOR = "Docente";

 $usuario = "Ramón Abramo";
 $rolActual = ROL_PROFESOR;
 ?>
 <div style="border: 2px solid #167D57; padding: 14px; border-radius: 8px; width: 320px; font-family: sans-seri
f;">
 <h3 style="margin: 0; color: #167D57;"><?= $usuario ?></h3>
 <p>Rol en la plataforma: <strong><?= $rolActual ?></strong></p>
 <small>Permisos: Acceso a gestión de temarios y corrección de prácticas.</small>
 </div>