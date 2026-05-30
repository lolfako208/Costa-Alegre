<?php
//sentencias y objeto
require_once("../conexiones/sentencias.php");
$obj = new objeto();

//Ejecucion de baja (al inicio para que se refleje)
if(isset($_POST['eliminar'])){
	$obj->bajaCurso($_POST['ideliminar']);
	echo "Curso eliminado";
}

//consulta y validacion
$resultado = $obj->consultarCursos();

if($resultado && $resultado -> num_rows == 0){
	echo "No hay cursos registrados.";
}else{
?>

<form action="" method="post" onsubmit="return confirm('¿Estás completamente seguro de que deseas eliminar a este curso? Esta acción no se puede deshacer.');">
	<select name="ideliminar" required>
		<?php
			while($registro = $resultado->fetch_assoc()){//Se itera sobre resultados para obtener mas datos necesarios
				$idAsignatura = $obj -> consultarAsignaturaDeCurso($registro['id']);
				
				while($asignaturas = $idAsignatura -> fetch_assoc()){
					$asignatura = $obj -> consultarAsignatura($asignaturas['idAsignatura']);

					while($asignatur = $asignatura -> fetch_assoc()){
						echo "<option value='".$registro["id"]."'>".$asignatur['nombre']." ".$registro['semestre']."°".$registro['grupo']."</option>";

					}

				}

			}
		?>
	</select>
	<input type="submit" name="eliminar" value="Eliminar curso">
</form>
<?php
}
?>