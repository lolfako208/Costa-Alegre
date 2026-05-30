<form>
    <h3>COMPAÑEROS DE CLASE: </h3>
    <?php
    //sentencias, objeto y consulta
        require_once("../conexiones/sentencias.php");
        $obj = new objeto();
        $cursos = $obj -> consultarCursoDeAlumno($_SESSION['idUsuario']);
        $alumnosRepetidos = array();//inicializa array vacio

        if($cursos && $cursos -> num_rows == 0){//validacion
            echo "No se encuentra registrado a cursos.";
        }else{
            while($curso = $cursos -> fetch_assoc()){//se itera sobre resultados
                $idAlumnos = $obj -> consultarAlumnosEnCurso($curso['idCurso']);
    
                while($idAlumno = $idAlumnos -> fetch_assoc()){
                    $alumnosCompletos = $obj -> cargarAlumnosEspecificos($idAlumno['idAlumno']);
    
                    //si el id del alumno no es igual al id del usuario actual y el id del alumno no se encuentra en el array de alumnos repetidos, se muestra su nombre completo
                    if($idAlumno['idAlumno'] != $_SESSION['idUsuario'] && !in_array($idAlumno['idAlumno'], $alumnosRepetidos)){
                        while($alumnoCompleto = $alumnosCompletos -> fetch_assoc()){
                            echo "<label>".$alumnoCompleto['nombre']." ".$alumnoCompleto['apellidos']."</label><br>";
                            $alumnosRepetidos[] = $idAlumno["idAlumno"];//se agrega al array de repetidos el id del alumno que se acaba de mostrar
                        }
                    }
                }
            }
        }
    ?>
</form>