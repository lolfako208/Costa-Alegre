<?php
//sentencias, objeto, y consulta de alumnos
require_once("../conexiones/sentencias.php");
$obj1 = new objeto();
$alumnos = $obj1->consultarAlumnos();

//validacion
if($alumnos && $alumnos -> num_rows == 0){
    echo "No hay alumnos disponibles.";
}else{
?>
    <form action="" method="post">
        Alumnos: 
        <select name="idAlumno" required>
            <?php
                //se itera sobre los resultados
                while($alumno = $alumnos -> fetch_assoc()){
                    //se muestran los resultados
                    echo "<option value='".$alumno["id"]."'>".$alumno["nombre"]." ".$alumno["apellidos"]."</option>";
                }
            ?>
        </select>    
        <input type="submit" name="consultarCurso" value="Mostrar cursos disponibles">
    </form>

<?php
}

if(isset($_POST['consultarCurso'])){
    //sentencias, objeto, y consulta de cursos 
    require_once("../conexiones/sentencias.php");
    $obj = new objeto();
    $obj2 = new objeto();
    $cursosDisponibles = $obj->consultaCursosDisponiblesParaAlumno($_POST['idAlumno']);

    if($cursosDisponibles && $cursosDisponibles -> num_rows == 0){//validacion
        echo "No hay cursos disponibles para el alumno seleccionado.";
    }else{
    ?>
        <form action="" method="post">
            <input type="hidden" name="idAlumno" value="<?php echo $_POST['idAlumno']?>"><!--id de alumno escondido-->
            <select name="idCurso" required>
                <?php
                    while($cursoDisponible = $cursosDisponibles -> fetch_assoc()){//se itera sobre los cursos disponibles para el alumno
                        $asignatura = $obj2 -> consultarAsignatura($cursoDisponible['idAsignatura']);//se consultan mas datos con los resultados

                        while($asignaturaUnica = $asignatura -> fetch_assoc()){
                            //se muestran datos necesarios
                            echo "<option value=".$cursoDisponible['id'].">".$asignaturaUnica['nombre']." ".$cursoDisponible['semestre']."°".$cursoDisponible['grupo']."</option>";
                        }    
                    }
                ?>
            </select>

            <input type="submit" name="darAlta" value="Dar de alta">
        </form>
<?php
    }
}

//se ejecuta el alta de la matricula
if(isset($_POST['darAlta'])){
    $alumno = $_POST['idAlumno'];
    $curso = $_POST['idCurso'];

    require_once("../conexiones/sentencias.php");
    $obj3 = new objeto();
    $obj3 -> altaMatricula($alumno, $curso);
    echo "Matricula agregada con exito.";
}
?>
