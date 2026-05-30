<form action="" method="post">
	<!--Pide los datos del nuevo usuario-->
	Nombre: <input type="text" name="nombreusuario" pattern="[A-Za-zÁÉÍÓÚáéíóúñÑ ]+" required><br>
	Apellidos: <input type="text" name="apellidos" pattern="[A-Za-zÁÉÍÓÚáéíóúñÑ ]+" required><br>
	CURP: <input type="text" name="curp" minlength="18" maxlength="18" style="text-transform: uppercase;" required><br>
	Correo electronico: <input type="email" name="correo" required><br>
	Contraseña: <input type="password" name="contraseña" required><br>
	Rol:
	<select name="rol" required> 
		<option name="rol" value="administrador">Administrador</option>
		<option name="rol" value="profesor">Profesor</option>
		<option name="rol" value="alumno">Alumno</option>
	</select><br>
	<br><br>
	<input type="submit" name="daraltausuario" value="Dar de alta">
</form>

<?php
//Procesa el formulario para dar de alta a un nuevo usuario
if (isset($_POST['daraltausuario'])) {
	$nombre = $_POST['nombreusuario'];
	$apellidos = $_POST['apellidos'];
	$curp = $_POST['curp'];
	$correo = $_POST['correo'];
	$contraseña = $_POST['contraseña'];
	$rol = $_POST['rol'];

	//Valida que la CURP no exista antes de dar de alta al nuevo usuario
	require_once("../conexiones/sentencias.php");
	$obj = new objeto();
	$validacion = $obj -> validarCURPExistente($curp);

	//Si la CURP no existe, se da de alta al nuevo usuario, si ya existe, se muestra un mensaje de error
	if($validacion && $validacion -> num_rows == 0){
		$obj -> altausuario($nombre, $apellidos, $curp, $correo, $contraseña, $rol);
		echo "Usuario agregado con exito.";
		echo "<script>
        setTimeout(function() {
            window.location.href = 'administrarusuarios.php';
        }, 1000); // 3000 milisegundos equivalen a 3 segundos
        </script>";
    	exit();
	}else{//Si la CURP ya existe, se muestra un mensaje de error
		echo "<label style='color: #FF0000;'>LA CURP INGRESADA YA ESTA REGISTRADA.</label>";
	}
}
?>