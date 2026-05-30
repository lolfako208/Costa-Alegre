<h3>Registro a Club Sabatino</h3>
<?php
    require_once("../conexiones/sentencias.php");
    $obj = new objeto();
    if(isset($_POST['inscribirse'])){
        $alumno = $_SESSION['idUsuario'];
        $sabatino = $_POST['idSabatino'];
        $obj -> altaInscripcionSabatino($sabatino, $alumno);
        echo "Inscripcion realizada con exito.";
    }
    $resultados = $obj -> consultarSabatinosDisponibles($_SESSION['idUsuario']);

    if($resultados && $resultados -> num_rows > 0):
?>

<form action="" method="post">
    Seleccione un club:<br><br>
    <select name="idSabatino" required>
        <?php
            while($resultado = $resultados -> fetch_assoc()){
                echo "<option value='".$resultado['id']."'>".$resultado['nombre']."</option>";
            }
        ?>
    </select><br><br>
    <input type="submit" name="inscribirse" value="Inscribirse">
</form>

<?php else: ?>
No hay cursos disponibles (por ahora).
<?php endif; ?>