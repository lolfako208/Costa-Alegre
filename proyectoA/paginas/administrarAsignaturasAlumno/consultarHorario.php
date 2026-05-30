<?php
//sentencias, objetos y consulta
require_once("../conexiones/sentencias.php");
$obj = new objeto();
$cursos = $obj -> consultarCursoDeAlumno($_SESSION['idUsuario']);

//validacion
if($cursos && $cursos -> num_rows == 0){
    echo "No tiene cursos disponibles.";
}else{
?>
    <form action="" method="post">
        <select name="idCurso" required>
            <?php
                while($curso = $cursos -> fetch_assoc()){//se itera sobre resultados para obtener mas datos
                    $cursoEspecifico = $obj -> consultarCursosEspecificos($curso['idCurso']);

                    while($cursoUnico = $cursoEspecifico -> fetch_assoc()){
                        $asignatura = $obj -> consultarAsignatura($cursoUnico['idAsignatura']);
        
                        while($asignaturaUnica = $asignatura -> fetch_assoc()){
                            echo "<option value='".$cursoUnico['id']."'>".$asignaturaUnica['nombre']." ".$cursoUnico['semestre']."°".$cursoUnico['grupo']."</option>";
                        }
                    }
                }
            
            ?>
        </select>
        <br><br><input type="submit" name="mostrarHorario" value="Mostrar horario">
    </form>
<?php 
}
    //se ejecuta consulta con datos para obtener y mostrar el horario correspondiente
    if(isset($_POST['mostrarHorario'])){
        echo "<h3>HORARIO</h3>";
        require_once("../conexiones/sentencias.php");
        $obj = new objeto();
        $cursoID = $_POST['idCurso'];
        $horarios = $obj -> consultarHorarios($cursoID);
    
        while($horario = $horarios -> fetch_assoc()){
            echo "Dia ".$horario['dia']." de ".$horario['horaInicio']." a ".$horario['horaFin']."<br>";
        }
    }
?>