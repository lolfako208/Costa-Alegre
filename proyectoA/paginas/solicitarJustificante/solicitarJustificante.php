<?php
    require_once("../conexiones/sentencias.php");
    $obj = new objeto();
    $idAlumno = $_SESSION['idUsuario']; 

    if(isset($_POST['solicitarJustificante'])){
        $falta = $_POST['fechaFalta'];
        $estado = 'En espera';
        $obj -> crearSolicitudJustificante($idAlumno, $falta, $estado);
        echo "Solicitud realizada con éxito. Seleccione 'Verificar estado de justificantes' para revisar el estado.";
    }

    $acumFaltas = array();
    $faltaConSolicitud = array();
    
    $faltasJustificadas = $obj -> consultarFechasConSolicitud($idAlumno);
    $matriculas = $obj -> consultarTodasMatriculasEspecificas($idAlumno); 
    
    if($faltasJustificadas){
        while($faltaJustificada = $faltasJustificadas -> fetch_assoc()){
            $faltaConSolicitud[] = $faltaJustificada['fechaFalta'];
        }
    }
            
    while($matricula = $matriculas -> fetch_assoc()){
        $faltas = $obj -> cargarFaltas($matricula['id']);
        
        while($falta = $faltas -> fetch_assoc()){
            $fecha = $falta['falta'];
            
            if(!in_array($fecha, $acumFaltas) && !in_array($fecha, $faltaConSolicitud)){
                $acumFaltas[] = $fecha;
            }
        }
    }
?>

<?php
    if(count($acumFaltas) > 0){
?>
        <form action="" method="post">
            <h3>Seleccione la falta a justificar: </h3>
            <select name="fechaFalta" required>
            <?php
                foreach($acumFaltas as $fecha){
                    echo "<option value='".$fecha."'>".$fecha."</option>";
                }
            ?>
            </select><br><br>
            <input type="submit" name="solicitarJustificante" value="Solicitar Justificante">
        </form>

<?php       
    } else {
        echo "<h3>Aviso</h3>";
        echo "No tienes faltas de asistencia sin solicitud de justificante.";
    }
?>