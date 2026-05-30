<?php
require_once("../conexiones/sentencias.php");
// Crear objetos para consultas
$obj = new objeto();
$obj1 = new objeto();
$obj2 = new objeto();
// Obtener los cursos que imparte el profesor actual
$idcursos = $obj->consultaCursosQueImparte($_SESSION['idUsuario']);

if($idcursos && $idcursos -> num_rows == 0){
    echo "No hay cursos disponibles.";
}else{
?>
    <form action="" method="post">
        Seleccione un curso: 
        <select name="idCurso" required>
            <?php
                // se itera sobre cursos del profesor
                while($idcurso = $idcursos -> fetch_assoc()){
                    $cursos = $obj1 -> consultarCursosEspecificos($idcurso['idCurso']);

                    while($curso = $cursos -> fetch_assoc()){
                        // Obtener información de la asignatura
                        $asignatura = $obj2 -> consultarAsignatura($curso['idAsignatura']);

                        while($asignaturaUnica = $asignatura -> fetch_assoc()){
                            echo "<option value='".$curso['id']."'>".$asignaturaUnica['nombre']." ".$curso['semestre']."°".$curso['grupo']."</option>";
                        }        
                    }    
                }
            ?>
        </select>
        <br><br><input type="submit" name="mostrarAlumnos" value="Mostrar alumnos matriculados">
    </form>

<?php
}

if(isset($_POST['mostrarAlumnos'])){
    // mostrar alumnos inscritos en el curso seleccionado
    require_once("../conexiones/sentencias.php");
    $obj = new objeto();
    $obj2 = new objeto();
    $idAlumnos = $obj -> consultarAlumnosEnCurso($_POST['idCurso']);

    ?>
    <form action="" method="post">
        <input type="hidden" name="idCurso" value="<?php echo $_POST['idCurso'];?>">
        <h3>Seleccione un alumno: </h3>
        <select name="idAlumno" required>
        <?php
            while($idAlumno = $idAlumnos -> fetch_assoc()){
                $alumnos = $obj2 -> cargarusuarios($idAlumno['idAlumno']);
                while($alumno = $alumnos -> fetch_assoc()){
                    echo "<option value='".$alumno['id']."'>".$alumno['nombre']." ".$alumno['apellidos']."</option>";
                }
            }
        ?>
        </select>
        <input type="submit" name="mostrar" value="Mostrar">
    </form>
<?php
}

if(isset($_POST['mostrar'])){
    // buscar la matrícula y las parciales ya calificadas
    require_once("../conexiones/sentencias.php");
    $alumno = $_POST['idAlumno'];
$curso = $_POST['idCurso'];
    $obj = new objeto();
    $matriculas = $obj -> consultarMatriculasEspecificas($alumno, $curso);
    
    while($matricula = $matriculas -> fetch_assoc()){
        $idMatricula = $matricula['id'];
    }

    $parcialesCalificadas = array();
    $consultaParcialesCalificadas = $obj -> consultarParcialesCalificadas($idMatricula);
    while($parcialCalificada = $consultaParcialesCalificadas -> fetch_assoc()){
        $parcialesCalificadas[] = $parcialCalificada['parcial'];
    }
?>
<form action="" method="post">
    <input type="hidden" name="idMatricula" value="<?php echo $idMatricula;?>">
    <br><br>Seleccione la parcial a modificar:<br>
    <?php
        if(count($parcialesCalificadas) == 0){
            echo "No hay parciales por modificar";
        }else{
            echo "<select name='parcial' required>";
            for($i = 1; $i <= 3; $i++){
                if(in_array($i, $parcialesCalificadas)){
                    echo "<option value='$i'>Parcial $i</option>";
                }
            }
            echo "</select>";
            echo "<input type='submit' name='modificar' value='Modificar'>";
        }
    ?> 
</form>
<?php
}

if(isset($_POST['modificar'])){
    //cargar la calificación actual para editarla
    require_once("../conexiones/sentencias.php");
    $obj = new objeto();
    $parcialSeleccionada = $_POST['parcial'];
    $matriculaSeleccionada = $_POST['idMatricula'];

    $calificacionConsultada = $obj -> consultarEvaluacionEspecifica($matriculaSeleccionada, $parcialSeleccionada);

    while($calificacionUnica = $calificacionConsultada -> fetch_assoc()){
        $calificacionActual = $calificacionUnica['calificacion'];
        $idEvaluacion = $calificacionUnica['id'];
    }

?>
    <form action="" method="post">
        <input type="hidden" name="parcial" value="<?php echo $_POST['parcial'];?>">
        <input type="hidden" name="idMatricula" value="<?php echo $_POST['idMatricula'];?>">
        Ingrese la calificacion correspondiente: <input type="number" step="any" min="0" max="10" name="calificacionIngresada" value="<?php echo $calificacionActual;?>" required>
        <input type="hidden" name="idEvaluacion" value="<?php echo $idEvaluacion?>">
        <br><input type="submit" name="modificarCalificacion" value="Modificar calificacion">    
    </form>
<?php
}
//se ejecuta modificacion de calificacion
if(isset($_POST['modificarCalificacion'])){
    $matricula = $_POST['idMatricula'];
    $calificacion = $_POST['calificacionIngresada'];
    $parcial = $_POST['parcial'];
    $idEvaluacion = $_POST['idEvaluacion'];

    require_once("../conexiones/sentencias.php");
    $obj = new objeto();
    $calificaciones = $obj -> modificarCalificaciones($idEvaluacion, $calificacion);
    echo "Calificacion modificada con exito.";
}

?>