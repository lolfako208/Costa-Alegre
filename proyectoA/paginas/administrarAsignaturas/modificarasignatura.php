<?php
//sentencias, objetos y consulta
require_once("../conexiones/sentencias.php");
$obj = new objeto();
$resultado = $obj->consultarCursos();

//validacion
if(!$resultado || $resultado -> num_rows == 0){
	echo "No hay cursos registrados.";
}else{
?>

<form action="" method="post">
	Seleccione el curso a modificar: <br>
	<select name="idmodificacion" required>
		<?php
			while($registro = $resultado -> fetch_assoc()){//itera sobre los resultados para obtener mas datos y mostrar los necesarios en el select
				$asignaturas = $obj -> consultarAsignatura($registro["idAsignatura"]);

				while($asignatura = $asignaturas -> fetch_assoc()){
					echo "<option value = '".$registro["id"]."'>".$asignatura["nombre"]." ".$registro['semestre']."°".$registro['grupo']."</option>";
				}
			}
		?>
	</select><br>
	<input type="submit" name="cargar" value="Cargar datos">
</form>

<?php
}

if(isset($_POST['cargar'])){
	//se consultan todos los datos del curso seleccionado para modificar
	require_once("../conexiones/sentencias.php");
	$obj = new objeto();
	$asignaturas = $obj->consultarAsignaturaDeCurso($_POST['idmodificacion']);
	$semestresYgrupos = $obj -> consultarSemestreYGrupo($_POST['idmodificacion']);
	$idCiclos = $obj -> consultarIDCiclo($_POST['idmodificacion']);
	$todosCiclos = $obj -> consultarCiclosEscolares();
	$todasAsignaturas = $obj -> consultarasignaturas();

	//unicamente se obtiene una fila, por lo que no es necesario usar while
	$idCicloOriginal = $idCiclos -> fetch_assoc();
	$idAsignaturaOriginal = $asignaturas -> fetch_assoc();
	$semestreYgrupo = $semestresYgrupos -> fetch_assoc();

?>
<form action="" method="post">
	Asignatura: 
	<select name="asignatura" required>
		<?php
		while($asignatura = $todasAsignaturas -> fetch_assoc()){//Se itera sobre todas las asignaturas...
			if($asignatura['id'] == $idAsignaturaOriginal['idAsignatura']){
				echo "<option value='".$asignatura['id']."' selected>".$asignatura['nombre']."</option>";//pero la asignatura anterior se selecciona
			} else {
				echo "<option value='".$asignatura['id']."'>".$asignatura['nombre']."</option>";
			}
		}
		?>
	</select><br>

	<!--se muestran campos con datos anteriores para modificacion-->
	Semestre: <input type="number" step="1" name="semestre" min="1" max="6" value="<?php echo $semestreYgrupo['semestre'];?>" required><br>
	Grupo: <input type="text" name="grupo" pattern="[A-G]" maxlength="1" value="<?php echo $semestreYgrupo['grupo'];?>" required><br>
	Ciclo: 
	<select name="cicloescolar" required>
		<?php
		while($ciclo = $todosCiclos -> fetch_assoc()){//lo mismo pasa con ciclos y asignaturas
			if($ciclo['id'] == $idCicloOriginal['idCiclo']){
				//se selecciona el anterior
				echo "<option value='".$ciclo['id']."' selected>".$ciclo['fechaInicio']." / ".$ciclo['fechaFin']."</option>";
			} else {
				//pero tambien aparecen los demas registrados
				echo "<option value='".$ciclo['id']."'>".$ciclo['fechaInicio']." / ".$ciclo['fechaFin']."</option>";
			}
		}
		?>
	</select><br>

	<!--se almacena el id en secreto-->
	<input type="hidden" name="id" value="<?php echo $_POST['idmodificacion'];?>">
	<input type="submit" name="modificar" value="Modificar">
</form>
<?php
}
//se ejecutan sentencias para modificar los aspectos del curso segun los datos anteriores
if(isset($_POST["modificar"])){
	$asignatura = $_POST["asignatura"];
	$semestre = $_POST['semestre'];
	$grupo = $_POST['grupo'];
	$ciclo = $_POST['cicloescolar'];
	$idCurso = $_POST['id'];

	require_once('../conexiones/sentencias.php');
	$obj = new objeto();
	$obj -> modificarasignatura($asignatura, $idCurso);
	$obj -> modificarSemestreYGrupo($semestre, $grupo, $idCurso);
	$obj -> modificarCicloEscolar($ciclo, $idCurso);
	echo "Curso modificado con exito";
}

?>