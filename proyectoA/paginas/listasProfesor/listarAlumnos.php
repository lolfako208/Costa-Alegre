<?php
require_once("../conexiones/sentencias.php");

$obj = new objeto();
$obj1 = new objeto();
$obj2 = new objeto();

$idcursos = $obj->consultaCursosQueImparte($_SESSION['idUsuario']);

if($idcursos && $idcursos -> num_rows == 0){
    echo "<h3 style='color:#e74c3c; text-align:center;'>No hay cursos disponibles para ti en este momento.</h3>";
}else{
?>
    <form action="" method="post">
        <label>📚 Seleccione un curso:</label>
        <select name="idCurso" class="caja-opciones" required>
            <?php
                while($idcurso = $idcursos -> fetch_assoc()){
                    $cursos = $obj1 -> consultarCursosEspecificos($idcurso['idCurso']);

                    while($curso = $cursos -> fetch_assoc()){
                        $asignatura = $obj2 -> consultarAsignatura($curso['idAsignatura']);

                        while($asignaturaUnica = $asignatura -> fetch_assoc()){
                            echo "<option value='".$curso['id']."'>✏️ ".$asignaturaUnica['nombre']." - Semestre ".$curso['semestre']."° Grupo ".$curso['grupo']."</option>";
                        }        
                    }    
                }
            ?>
        </select>
        <button type="submit" name="mostrarAlumnos">Listar Alumnos</button><br>
    </form><br>
<?php
} 

if(isset($_POST['mostrarAlumnos'])){
    require_once("../conexiones/sentencias.php");
    $obj = new objeto();
    $obj2 = new objeto();
    
    $idAlumnos = $obj -> consultarAlumnosEnCurso($_POST['idCurso']);

    if($idAlumnos && $idAlumnos -> num_rows == 0){
        echo "<h3 style='color:#e74c3c; text-align:center;'>No hay alumnos matriculados en el curso seleccionado.</h3>";
    }else{
        while($idAlumno = $idAlumnos -> fetch_assoc()){
            $alumnos = $obj2 -> cargarusuarios($idAlumno['idAlumno']);

                while($alumno = $alumnos -> fetch_assoc()){
                    echo "<span>👤 " . $alumno['nombre'] . " " . $alumno['apellidos'] . "</span><br>";

                }
            }
    }
}
?>