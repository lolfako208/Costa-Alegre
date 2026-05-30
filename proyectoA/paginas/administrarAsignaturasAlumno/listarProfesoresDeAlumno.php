<?php
//sentencias, objeto, consulta
require_once("../conexiones/sentencias.php");
$obj = new objeto();
$idCursos = $obj -> consultarCursoDeAlumno($_SESSION['idUsuario']);

if($idCursos && $idCursos -> num_rows == 0){//validacion
    echo "No se encuentra registrado a ningun curso";
}else{
?>
    <form action="" method="post">
        <h3>PROFESORES</h3> 
        <?php
            //se itera sobre los resultados para obtener mas informacion dentro de sus respectivas tablas
            while($idCurso = $idCursos -> fetch_assoc()){
                $cursoCompleto = $obj -> consultarCursosEspecificos($idCurso['idCurso']);

                while($cursoUnico = $cursoCompleto -> fetch_assoc()){
                    $asignatura = $obj -> consultarAsignatura($cursoUnico['idAsignatura']);

                    while($asignaturaUnica = $asignatura -> fetch_assoc()){
                        $profesoresImparten = $obj -> consultarProfesorDeCurso($idCurso['idCurso']);    

                        while($profesorImparte = $profesoresImparten -> fetch_assoc()){
                            $profesoresCompletos = $obj -> consultarProfesoresPorId($profesorImparte['idProfesor']);

                            while($profesorCompleto = $profesoresCompletos -> fetch_assoc()){
                                //se muestra profesor con su nmbre completo y curso que imparte
                                echo $profesorCompleto['nombre']." ".$profesorCompleto['apellidos']." — ".$asignaturaUnica['nombre']." ".$cursoUnico['semestre']."°".$cursoUnico['grupo']."<br>";
                            }
                        }
                    }
                }
            }
        ?>
    </form>
<?php
}
?>