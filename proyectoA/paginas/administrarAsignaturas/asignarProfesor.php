<form action="" method="post">
    Seleccione el profesor a asignar: <br>
    <select name="idProfesor" required>
        <?php
            //sentencias, objetos
            require_once("../conexiones/sentencias.php");
            $obj = new objeto();
            $profesores = $obj -> consultarprofesores();

            while($profesor = $profesores -> fetch_assoc()){//Se itera sobre resultados
                echo "<option value='".$profesor['id']."'>".$profesor['nombre']." ".$profesor['apellidos']."</option>";
            }
        ?>

    </select>
    <br><br><input type="submit" name="mostrarCursos" value="Mostrar cursos">
</form>

<?php
    //sentencias y objetos
    if(isset($_POST['mostrarCursos'])){
        require_once("../conexiones/sentencias.php");
        $obj = new objeto();
        $obj1 = new objeto();
        //consulta para obtener cursos que el profesor NO imparte
        $cursosDisponibles = $obj -> consultaCursosDisponiblesParaProfesor($_POST['idProfesor']);

        //Validacion
        if($cursosDisponibles && $cursosDisponibles -> num_rows == 0){
            echo "El profesor seleccionado no tiene cursos disponibles.";
        }else{
        ?>
            <form action="" method="post">
                <input type="hidden" name="idProfesor" value="<?php echo $_POST['idProfesor']?>">
                <select name="idCurso" required>
                    <?php
                        while($curso = $cursosDisponibles -> fetch_assoc()){//Se itera sobre resultados para hacer consultas y mostrar todo
                            $asignatura = $obj1 -> consultarAsignatura($curso['idAsignatura']);

                            while($asignaturaUnica = $asignatura -> fetch_assoc()){
                                echo "<option value='".$curso['id']."'>".$asignaturaUnica['nombre']." ".$curso['semestre']."°".$curso['grupo']."</option>";
                            }
                        }
                    
                    ?>
                </select>
                <br><br><input type="submit" name="asignar" value="Asignar">
            </form>
<?php
        }
    }
    //sentencias, objetos, datos, y asignacion
    if(isset($_POST['asignar'])){
        $profesor = $_POST['idProfesor'];
        $curso = $_POST['idCurso'];

        require_once("../conexiones/sentencias.php");
        $obj = new objeto();
        $obj -> asignarProfesorACurso($profesor, $curso);
        echo "Profesor asignado";
    }
?>