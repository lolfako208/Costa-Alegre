<!--formulario de alta-->
<form action="" method="post">
	Fecha de inicio: <input type="date" name="fechaInicio" required><br><br>
	Fecha de fin: <input type="date" name="fechaFin" required><br><br>
	<input type="submit" name="daralta" value="Dar de alta">
</form>
<?php
//se guardan datos ingresados, se llaman sentencias, instancian objetos y se ejecuta alta
if(isset($_POST['daralta'])){
	$fechaInicio = $_POST['fechaInicio'];
	$fechaFin = $_POST['fechaFin'];

	require_once("../conexiones/sentencias.php");
	$obj = new objeto();
	$obj -> altaciclo($fechaInicio, $fechaFin);
	echo "Ciclo escolar agregado con exito.";
	//validacion
	echo "<script>
        setTimeout(function() {
            window.location.href = 'administrarAsignaturas.php';
        }, 1000);
        </script>";
    exit();
}
?>