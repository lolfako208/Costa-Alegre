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
        <h3>MODIFICAR FALTAS</h3>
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
        <input type="submit" name="cargar" value="Cargar faltas">
    </form>
<?php
    }
}

if(isset($_POST['cargar'])){
    require_once("../conexiones/sentencias.php");
    $obj = new objeto();
    $idMatriculas = $obj -> consultarMatriculasEspecificasDeCurso($_POST['idAlumno'], $_POST['idCurso']);
    $hayFaltas = false;
    $opcionesSelect = "";


    while($idMatricula = $idMatriculas -> fetch_assoc()){
        $faltas = $obj -> cargarFaltas($idMatricula['id']);
        
        if($faltas && $faltas->num_rows > 0){
            $hayFaltas = true;
            
            while($falta = $faltas -> fetch_assoc()){
                $opcionesSelect .= "<option value='".$falta['id']."'>".$falta['falta']."</option>";
            }
        }
    }

    if($hayFaltas == true){
        ?>
        <form action="" method="post">
            <input type="hidden" name="idCurso" value="<?php echo $_POST['idCurso'];?>">
            <input type="hidden" name="idAlumno" value="<?php echo $_POST['idAlumno'];?>">
            <h3>Seleccione una falta: </h3>
            <select name="idFalta" required>
                <?php echo $opcionesSelect; ?>
            </select>
            <input type="submit" name="modificar" value="Modificar falta"> 
        </form>
        <?php
    } else{
        echo "<br>El alumno seleccionado no tiene faltas en esta asignatura.";
    }

}

if(isset($_POST['modificar'])){
    require_once("../conexiones/sentencias.php");
    $obj = new objeto();
    $idFaltaModificar = $_POST['idFalta'];
    $faltaAnterior = $obj -> consultarFalta($idFaltaModificar);

    while($valorFaltaAnterior = $faltaAnterior -> fetch_assoc()){
        $faltaAnteriorUnica = $valorFaltaAnterior['falta'];
    }

    ?>
    <form action="" method="post">
        <h3>Ingrese la falta nueva: </h3>
        <input type="hidden" name="idFalta" value="<?php echo $idFaltaModificar;?>">
        <input type='date' name='faltaModificada' value='<?php echo $faltaAnteriorUnica;?>' required>
        <input type="submit" name="guardarFalta" value="Guardar cambios">
    </form>
<?php
}

if(isset($_POST['guardarFalta'])){
    require_once("../conexiones/sentencias.php");
    $obj = new objeto();
    $faltaNueva = $_POST['faltaModificada'];
    $idFaltaModificada = $_POST['idFalta'];
    $obj -> modificarFaltas($idFaltaModificada, $faltaNueva);
    echo "Falta modificada con exito.";
}
?>