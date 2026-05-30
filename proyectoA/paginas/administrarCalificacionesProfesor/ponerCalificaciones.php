<?php
require_once("../conexiones/sentencias.php");
$obj = new objeto();
$obj1 = new objeto();
$obj2 = new objeto();
$idcursos = $obj->consultaCursosQueImparte($_SESSION['idUsuario']);

if($idcursos && $idcursos -> num_rows == 0){
    echo "No hay cursos disponibles.";
}else{
?>
    <form action="" method="post">
        Seleccione un curso:
        <select name="idCurso" required>
            <?php 
                while($idcurso = $idcursos -> fetch_assoc()){
                    $cursos = $obj1 -> consultarCursosEspecificos($idcurso['idCurso']);

                    while($curso = $cursos -> fetch_assoc()){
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
    require_once("../conexiones/sentencias.php");
    $obj = new objeto();
    $obj2 = new objeto();
    $idAlumnos = $obj -> consultarAlumnosEnCurso($_POST['idCurso']);

    if($idAlumnos && $idAlumnos -> num_rows == 0){
        echo "No hay alumnos en el curso seleccionado.";
    }else{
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
}
if(isset($_POST['mostrar'])){
    require_once("../conexiones/sentencias.php");
    $alumno = $_POST['idAlumno'];
    $curso = $_POST['idCurso'];
    $obj = new objeto();
    $matriculas = $obj -> consultarMatriculasEspecificas($alumno, $curso);
    $idMatricula = null;

    $matricula = $matriculas -> fetch_assoc();

    if($matricula){
        $idMatricula = $matricula['id'];
    }else{
        echo "El alumno seleccionado no esta matriculado.";
        return;
    }

    $parcialesCalificadas = array();
    $consultaParcialesCalificadas = $obj -> consultarParcialesCalificadas($idMatricula);
    while($parcialCalificada = $consultaParcialesCalificadas -> fetch_assoc()){
        $parcialesCalificadas[] = $parcialCalificada['parcial'];
    }
?>
    <form action="" method="post">
        <input type="hidden" name="idMatricula" value="<?php echo $idMatricula;?>">
        <br><br>Seleccione la parcial a calificar:<br>
            <?php
                if(count($parcialesCalificadas) >= 3){
                    echo "No hay parciales por calificar";
                }else{
                    echo "<select name='parcial' required>";
                    for($i = 1; $i <= 3; $i++){
                        if(!in_array($i, $parcialesCalificadas)){
                            echo "<option value='$i'>Parcial $i</option>";
                        }
                    }
                    echo "</select>";
                    echo "<input type='submit' name='calificar' value='Calificar'>";
                }
            ?> 
    </form>
<?php
}

if(isset($_POST['calificar'])){
    ?>
    <form action="" method="post">
        <input type="hidden" name="parcial" value="<?php echo $_POST['parcial'];?>">
        <input type="hidden" name="idMatricula" value="<?php echo $_POST['idMatricula'];?>">
        Ingrese la calificacion correspondiente: <input type="number" step="any" min="0" max="10" name="calificacionIngresada">
        <br><input type="submit" name="guardarCalificacion" value="Guardar calificacion">    
    </form>
<?php
}

if(isset($_POST['guardarCalificacion'])){
    $matricula = $_POST['idMatricula'];
    $calificacion = $_POST['calificacionIngresada'];
    $parcial = $_POST['parcial'];

    require_once("../conexiones/sentencias.php");
    $obj = new objeto();
    $calificaciones = $obj -> ponerCalificaciones($matricula, $_SESSION['idUsuario'], $parcial, $calificacion);
    echo "Calificacion guardada con exito";
}

?>