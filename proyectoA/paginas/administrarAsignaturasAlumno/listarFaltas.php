<?php
//sentencias, objeto y consulta
require_once("../conexiones/sentencias.php");
$obj = new objeto();
$matriculasAlumno = $obj -> consultarTodasMatriculasEspecificas($_SESSION['idUsuario']);

//validacion
if($matriculasAlumno && $matriculasAlumno -> num_rows == 0){
    echo "No se encuentra matriculado a ningun curso.";
}else{
?>
<form action="" method="post">
    <h3>Seleccione un curso: </h3>
    <select name="idMatricula" required>
        <?php
        //se itera sobre resultados para obtener mas datos necesarios
            while($matricula = $matriculasAlumno -> fetch_assoc()){
                $cursos = $obj -> consultarCursosEspecificos($matricula['idCurso']);

                while($curso = $cursos -> fetch_assoc()){
                    $asignaturas = $obj -> consultarAsignatura($curso['idAsignatura']);

                    while($asignatura = $asignaturas -> fetch_assoc()){
                        echo "<option value='".$matricula['id']."'>".$asignatura['nombre']." ".$curso['semestre']."°".$curso['grupo']."</option>";
                    }
                }
            }
        ?>
    </select><br><br>
    <input type="submit" name="listarFaltas" value="Listar faltas">
</form>
<?php
}
    if(isset($_POST['listarFaltas'])){
        //sentencias, objeto y consulta de faltas
        echo "<h3>Faltas en asignatura: </h3>";
        require_once("../conexiones/sentencias.php");
        $obj = new objeto();
        $faltas = $obj -> cargarFaltas($_POST['idMatricula']);

        if($faltas == $faltas -> num_rows > 0){//si hay faltas se muestran
            while($falta = $faltas -> fetch_assoc()){
                echo "Fecha: ".$falta['falta']." — Estado: ".$falta['estado']."<br>";
            }
        }else{//validacion
            echo "No tiene faltas en esta asignatura.";
        }

    }
?>