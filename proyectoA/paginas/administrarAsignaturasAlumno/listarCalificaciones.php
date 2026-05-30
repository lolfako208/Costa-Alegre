<?php
//sentencias, objeto y consulta
require_once("../conexiones/sentencias.php");
$obj = new objeto();
$idCursos = $obj -> consultarCursoDeAlumno($_SESSION['idUsuario']);

if($idCursos && $idCursos -> num_rows == 0){//validacion
    echo "No se encuentra registrado a ningun curso.";
}else{
?>
    <form action="" method="post">
        Seleccione un curso: 
        <select name="idCurso" required>
            <?php
                while($idCurso = $idCursos -> fetch_assoc()){//se itera sobre resultados
                    $cursoCompleto = $obj -> consultarCursosEspecificos($idCurso['idCurso']);

                    while($cursoUnico = $cursoCompleto -> fetch_assoc()){
                        $asignatura = $obj -> consultarAsignatura($cursoUnico['idAsignatura']);

                        while($asignaturaUnica = $asignatura -> fetch_assoc()){
                            //se muestran resultados necesarios en select
                            echo "<option value='".$cursoUnico['id']."'>".$asignaturaUnica['nombre']." ".$cursoUnico['semestre']."°".$cursoUnico['grupo']."</option>";
                        }
                    }
                }
            ?>
        </select>
        <input type="submit" name="mostrar" value="Mostrar Calificaciones">
    </form>
<?php
}
    if(isset($_POST['mostrar'])){
        //sentencias, objeto y consulta con datos anteriores
        echo "<h3>CALIFICACIONES</h3>";
        require_once("../conexiones/sentencias.php");
        $obj = new objeto();
        $idMatriculas = $obj -> consultarMatriculasEspecificasDeCurso($_SESSION['idUsuario'], $_POST['idCurso']);

        while($idMatricula = $idMatriculas -> fetch_assoc()){//se itera sobre matriculas
            $calificaciones = $obj -> cargarTodasEvaluaciones($idMatricula['id']);//se obtienen evaluaciones de matricula

            if($calificaciones -> num_rows == 0){//validacion
                echo "Aun no hay calificaciones disponibles.";
            }else{
                while($calificacion = $calificaciones -> fetch_assoc()){//se muestran calificaciones
                    echo "Parcial ".$calificacion['parcial'].": ".$calificacion['calificacion']."<br>";
                }
            }
        }
    }
?>