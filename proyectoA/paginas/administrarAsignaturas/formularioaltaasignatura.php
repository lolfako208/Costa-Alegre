<form action="" method="post">
	<!--Campo validado para solo aceptar letras-->
	Nombre: <input type="text" name="nombreasignatura" pattern="[A-Za-zÁÉÍÓÚáéíóúñÑ ]+" required><br>
	<input type="submit" name="daraltaasignatura" value="Dar de alta">
</form>

<?php
//Se ejecuta alta de asignatura con datos anteriores
if(isset($_POST['daraltaasignatura'])){
	$nombreasignatura = $_POST['nombreasignatura'];

	require_once("../conexiones/sentencias.php");
	$obj = new objeto();
	$obj -> altaasignatura($nombreasignatura);
	echo "Asignatura agregada con exito.";
}

?>