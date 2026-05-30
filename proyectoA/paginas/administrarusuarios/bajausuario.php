<?php
//sentencias, objeto, ejecuta consulta usuarios
require_once("../conexiones/sentencias.php");
$obj = new objeto();

//se ejecuta baja primero para que se actualice y no muestre usuario eliminado
if(isset($_POST['eliminar'])){
	$obj->bajausuario($_POST['ideliminar']);
	}
	
	$resultado = $obj->consultarusuarios();
	
	if($resultado && $resultado -> num_rows == 0){
		echo "No hay usuarios registrados.";
		}else{
			?>
<!---- Formulario para eliminar usuario, confirmacion de eliminacion con onsubmit -->
<form action="" method="post" onsubmit="return confirm('¿Estás completamente seguro de que deseas eliminar a este usuario? Esta acción no se puede deshacer.');">
	Seleccione el usuario a dar de baja (accion permanente): <br><br>
	<select name="ideliminar" required>
		<?php

//se itera sobre todos los usuarios registrados
while($registro = $resultado->fetch_assoc()){
	echo "<option value='".$registro["id"]."'>".$registro["nombre"]." ".$registro["apellidos"]."</option>";
	}
	?>
	</select>
	<input type="submit" name="eliminar" value="Eliminar usuario">
</form>
<?php
}
//mensaje de exito
if(isset($_POST['eliminar'])){
	echo "Usuario eliminado";	
}
?>