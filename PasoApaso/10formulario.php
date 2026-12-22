 <form method="get">
     <div>
         <label for="nombre">Nombre</label>
         <input type="text" name="nombre" id="nombre">
     </div>
     <div>
         <label for="edad">Edad</label>
         <input type="text" name="Edad" id="Edad">
     </div>
      <div>
         <label for="correo">Correo</label>
         <input type="text" name="Correo" id="Correo">
     </div>
        <div>
         <button type="reset" name="boton">Borrar Datos</button>
         <input type="hidden" name="boton" value="borrar">
         <!-- Borrar los datos introducidos -->
     </div>
       <div>
         <button type="submit" name="boton">Añadir Datos</button>  
         <!-- volver a añadir datos -->
     </div>
      <div>
         <button type="reset" name="boton">Eliminar Todo</button> 
         <!-- eliminar los datos -->
     </div>
 </form>
 <h3>No hay datos</h3>
  