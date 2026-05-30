<?php 
//sentencias, objeto, consulta de usuarios
require_once("../conexiones/sentencias.php");
$obj = new objeto();
$resultado = $obj->consultarusuarios();

//validacion
if($resultado && $resultado -> num_rows == 0){
	echo "No hay usuarios registrados";
}else{
?>
<form action="" method="post">
	<select name="idmodificacion" required>
		<?php
			//
			while($registro = $resultado->fetch_assoc()){
				echo "<option value = '".$registro["id"]."'>".$registro["nombre"]." ".$registro["apellidos"]."</option>";
			} 
		?>
	</select>
	<input type="submit" name="cargar" value="Cargar datos">
</form>

<?php
}

//proceso para cargar datos
if(isset($_POST["cargar"])){
	//sentencias, objeto, consulta de usuarios
	require_once("../conexiones/sentencias.php");
	$obj = new objeto();
	$resultado = $obj->cargarusuarios($_POST['idmodificacion']);

	while($registro = $resultado->fetch_assoc()){
		?>
		<form action="" method="post">
			<!--se cargan todos los datos recaudados a modificar del usuario, en campos validados-->
			Nombre: <input type="text" name="nombre" value="<?php echo $registro["nombre"];?>" pattern="[A-Za-zÁÉÍÓÚáéíóúñÑ ]+" required>
			Apellidos: <input type="text" name="apellidos" value="<?php echo $registro["apellidos"];?>" pattern="[A-Za-zÁÉÍÓÚáéíóúñÑ ]+" required>
			CURP: <input type="text" name="curp" value="<?php echo $registro["curp"];?>" minlength="18" maxlength="18">
			Correo electronico: <input type="text" name="correo" value="<?php echo $registro["correo"];?>" required>
			Contraseña: <input type="text" name="contraseña" value="<?php echo $registro["contraseña"];?>" required>
			Rol:
			<select id="rol" name="rol" required>
				<option value="administrador" <?php if($registro["rol"] == "administrador") echo "selected";?>>Administrador</option>
				<option value="profesor" <?php if($registro["rol"] == "profesor") echo "selected";?>>Profesor</option>
				<option value="alumno" <?php if($registro["rol"] == "alumno") echo "selected";?>>Alumno</option>
			</select>

			<input type="hidden" name="id" value="<?php echo $_POST["idmodificacion"];?>">
			<input type="submit" name="modificar" value="Modificar"> 
		</form>
<?php
	}
}
//
if(isset($_POST["modificar"])){
	//se guardan todos los datos anteriores, modificados
	$nombre = $_POST['nombre'];
	$apellidos = $_POST['apellidos'];
	$curp = $_POST['curp'];
	$correo = $_POST['correo'];
	$contraseña = $_POST['contraseña'];
	$rol = $_POST['rol'];
	$id = $_POST['id'];

	//sentencias, objeto, ejecutar modificacion de usuario
	require_once("../conexiones/sentencias.php");
	$obj = new objeto();
	$obj->modificarusuario($nombre, $apellidos, $curp, $correo, $contraseña, $rol, $id);
	echo "Usuario modificado con exito";
	echo "<script>
        setTimeout(function() {
            window.location.href = 'administrarusuarios.php';
        }, 1000); // 3000 milisegundos equivalen a 3 segundos
        </script>";
    exit();
}

?>