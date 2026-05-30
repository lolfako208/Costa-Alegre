<?php
    require_once("../conexiones/sentencias.php");
    $obj = new objeto();
    $resultados = $obj->consultaSabatinosDeAlumno($_SESSION['idUsuario']);
    
    if($resultados && $resultados -> num_rows > 0):
?>

<!DOCTYPE html>


<form action="" method="post">
    <h3>Asistencias a Clubes Sabatinos</h3>
    Selecciona un club:<br><br>
    <select name="idInscripcion" required> 
        <?php
            while($resultado = $resultados -> fetch_assoc()){
                $datosSabatinos = $obj -> consultarDatosSabatino($resultado['id']);

                while($datosSabatino = $datosSabatinos -> fetch_assoc()){
                    echo "<option value='".$resultado['id']."'>".$datosSabatino['nombre']."</option>";
                }
            }
        ?>
    </select><br><br>
    <input type="submit" name="cargarAsistencias" value="Cargar asistencias">
</form>

<?php
    if(isset($_POST['cargarAsistencias'])){
        require_once("../conexiones/sentencias.php");
        $obj = new objeto();
        $inscripcion = $_POST['idInscripcion'];
        $resultados = $obj -> cargarAsistenciasSabatino($inscripcion);
        echo "<h3>Asistencias</h3>";

        if($resultados && $resultados -> num_rows > 0){
            while($resultado = $resultados -> fetch_assoc()){
                echo "Asistencia en el dia: ".$resultado['asistencia']."<br>";
            }
        }else{
            echo "No hay asistencias registradas.";
        }
    }
?>

<?php else: ?>
No se encuetra registrado a un club sabatino.
<?php endif; ?>