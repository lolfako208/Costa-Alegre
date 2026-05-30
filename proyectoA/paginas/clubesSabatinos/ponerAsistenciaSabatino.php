<?php
session_start();
require_once("./conexiones/sentencias.php");
$obj = new objeto();
$sabatinos = $obj -> consultarProfesorConSabatinos($_SESSION['idUsuario']);

if($sabatinos && $sabatinos -> num_rows == 0){
    echo "No hay sabatinos disponibles.";
}else{
?>
    <h3>Poner asistencia</h3>
    <form action="" method="post">
        Seleccione un club:<br><br>
        <select name="idSabatino" required>
            <?php

                while($sabatino = $sabatinos -> fetch_assoc()){
                    echo "<option value='".$sabatino['id']."'>".$sabatino['nombre']."</option>";
                }
            ?>
        </select><br><br>
        <input type="submit" name="cargarAlumnos" value="Cargar alumnos">
    </form>

<?php
}

// Si la consulta fue exitosa Y además tiene filas...
if($inscripciones && $inscripciones->num_rows > 0){
?>
    <form action="" method="post">
        <br><br>Seleccione un alumno:<br><br>
        <select name="idInscripcion" required>
        <?php
            while($inscripcion = $inscripciones->fetch_assoc()){
                $alumnos = $obj->consultarAlumnosPorID($inscripcion['idAlumno']);
                while($alumno = $alumnos->fetch_assoc()){
                    echo "<option value='".$inscripcion['id']."'>".$alumno['nombre']." ".$alumno['apellidos']."</option>";
                }
            }
        ?>
        </select><br><br>
        <input type="submit" name="ponerAsistencia" value="Poner asistencia">
    </form>
<?php
} else {
    // Si falló la consulta o simplemente no hay alumnos inscritos
    echo "<br>No hay alumnos en el club seleccionado o el club no existe.";
}

if(isset($_POST['ponerAsistencia'])){
    $inscripcion = $_POST['idInscripcion'];    
?>

    <form action="" method="post">
        <br><br>Ingrese la fecha de la asistencia a registrar:<br><br>
        <input type="date" name="asistencia" required><br><br>
        <input type="submit" name="guardarAsistencia" value="Guardar asistencia"><br><br>
        <input type="hidden" name="idInscripcion" value="<?php echo $inscripcion; ?>">
    </form>

<?php
}

if(isset($_POST['guardarAsistencia'])){
    require_once("./conexiones/sentencias.php");
    $obj = new objeto();
    $inscripcion = $_POST['idInscripcion'];
    $asistencia = $_POST['asistencia'];
    $obj -> guardarAsistenciaSabatino($inscripcion, $asistencia);
    echo "Asistencia guardada con exito.";
}
?>



