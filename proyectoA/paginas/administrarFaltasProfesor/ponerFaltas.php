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
        <h3>PONER FALTAS</h3>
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
        echo "No hay alumnos matriculados en el curso seleccionado.";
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
            <input type="submit" name="mostrar" value="Poner falta">
        </form>
<?php
    }
}

if(isset($_POST['mostrar'])){
    ?>
    <br><br>
    <form action="" method="post">
        <input type="hidden" name="idAlumno" value="<?php echo $_POST['idAlumno'];?>">
        <input type="hidden" name="idCurso" value="<?php echo $_POST['idCurso'];?>">
        Ingrese la fecha de la falta: <input type="date" name="fechaFalta" required><br>
        <input type="submit" name="guardarFalta" value="Guardar Falta">
    </form>
<?php
}

if(isset($_POST['guardarFalta'])){
    require_once('../conexiones/sentencias.php');
    $obj = new objeto();
    $idMatriculas = $obj -> consultarMatriculasEspecificasDeCurso($_POST['idAlumno'], $_POST['idCurso']);
    $estado = 'Sin Justificar';
    $falta = $_POST['fechaFalta'];

    while($idMatricula = $idMatriculas -> fetch_assoc()){
        $idReal = $idMatricula['id'];
        $falta = $obj -> altaFalta($idReal, $falta, $estado);
        echo "Falta guardada con exito.";
    }
}
?>
