<?php
require_once("../conexiones/sentencias.php");

$obj = new objeto();
$obj1 = new objeto();
$obj2 = new objeto();

$idcursos = $obj->consultaCursosQueImparte($_SESSION['idUsuario']);

if($idcursos && $idcursos -> num_rows == 0){
    echo "<h3>No hay cursos disponibles para mostrar faltas.</h3>";
}else{
?>
    <form action="" method="post">
        <h3>📊 Reporte de Inasistencias</h3>
        <p style="margin-bottom: 10px; color: #666;">Seleccione un curso para ver el acumulado de faltas:</p>
        <select name="idCurso" class="caja-seleccion" required>
            <?php
                while($idcurso = $idcursos -> fetch_assoc()){
                    $cursos = $obj1 -> consultarCursosEspecificos($idcurso['idCurso']);
                    while($curso = $cursos -> fetch_assoc()){
                        $asignatura = $obj2 -> consultarAsignatura($curso['idAsignatura']);
                        while($asignaturaUnica = $asignatura -> fetch_assoc()){
                            echo "<option value='".$curso['id']."'>".$asignaturaUnica['nombre']." — ".$curso['semestre']."°".$curso['grupo']."</option>";
                        }        
                    }    
                }
            ?>
        </select>
        <input type="submit" name="mostrarAlumnos" value="Ver Lista de Alumnos">
    </form><br>

<?php
}

if(isset($_POST['mostrarAlumnos'])){
    $idAlumnos = $obj -> consultarAlumnosEnCurso($_POST['idCurso']);
    
    if($idAlumnos && $idAlumnos -> num_rows == 0){
        echo "<div class='seccion-reporte' style='border-color: #e74c3c;'>No hay alumnos matriculados en este curso.</div>";
    }else{
    ?>
        <h3>📉 Acumulado de Faltas</h3>
        <form action="" method="post">
            <?php
                while($idAlumno = $idAlumnos -> fetch_assoc()){
                    $alumnos = $obj2 -> cargarusuarios($idAlumno['idAlumno']);

                    while($alumno = $alumnos -> fetch_assoc()){
                        $matriculas = $obj -> consultarMatriculasEspecificasDeCurso($alumno['id'], $_POST['idCurso']);
                        $numFaltas = 0;

                        while($matricula = $matriculas -> fetch_assoc()){
                            $faltas = $obj -> consultarFaltaDeAlumno($matricula['id']);
                            if($faltas){
                                $numFaltas = $faltas -> num_rows;
                            }
                        }

                        echo "<div class='tarjeta-alumno'>";
                        echo "<span>👤 " . $alumno['nombre'] . " " . $alumno['apellidos'] . " — </span>";
                        echo "<span>Total: " . $numFaltas . "</span><br>";
                        echo "</div>";
                    }
                }
            ?>
        </form>
<?php
    }
}
?>