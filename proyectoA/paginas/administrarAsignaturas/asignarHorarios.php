<?php
//sentencias y objetos
require_once("../conexiones/sentencias.php");
$obj = new objeto();
$obj1 = new objeto();
$cursos = $obj -> consultarCursos();

//validacion
if($cursos && $cursos -> num_rows == 0){
    echo "No hay cursos disponibles";
}else{
?>
<form action="" method="post">
    <select name="idCurso" required>
        <?php
            //se itera sobre resultados
            while($curso = $cursos -> fetch_assoc()){
                $asignatura = $obj1 -> consultarAsignatura($curso['idAsignatura']);//Consulta con resultados

                while($asignaturaUnica = $asignatura -> fetch_assoc()){
                    //Muestra resultados necesarios
                    echo "<option value='".$curso['id']."'>".$asignaturaUnica['nombre']." ".$curso['semestre']."°".$curso['grupo']."</option>";
                }
            }
        
        ?>
    </select>
    <br><br>

    <!--Seleccionar dia para horario-->
    Dia de la semana:
	<select name="diaSemana" required>
		<option value="lunes">Lunes</option>
		<option value="martes">Martes</option>
		<option value="miercoles">Miercoles</option>
		<option value="jueves">Jueves</option>
		<option value="viernes">Viernes</option>
		<option value="sabado">Sabado</option>
	</select><br>
	Hora de inicio: <input type="time" name="horaInicio" required><br>
	Hora de fin: <input type="time" name="horaFin" required> 
	<br><br>

    <input type="submit" name="guardarHorario" value="Guardar horario del dia">
</form>

<?php
}

if(isset($_POST['guardarHorario'])){
    //Si se presiono el boton del formulario, se guardan datos anteriores y se ejecutan sentencias de alta
    require_once('../conexiones/sentencias.php');
    $obj = new objeto();
    $curso = $_POST['idCurso'];
    $dia = $_POST['diaSemana'];
    $horaInicio = $_POST['horaInicio'];
    $horaFin = $_POST['horaFin'];

    $obj -> altaHorario($curso, $dia, $horaInicio, $horaFin);
    echo "Horario de $dia asignado con exito.";
    echo "<script>
        setTimeout(function() {
            window.location.href = 'administrarAsignaturas.php';
        }, 1000); // 3000 milisegundos equivalen a 3 segundos
        </script>";
    exit();//Se cierra formulario actual
}

?>