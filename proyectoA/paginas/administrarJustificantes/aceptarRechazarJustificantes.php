<?php
    require_once("../conexiones/sentencias.php");
    $obj = new objeto();
?>

<style>
    .modulo-justificantes {
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        color: #344966;
    }
    
    .titulo-seccion {
        color: #344966;
        border-bottom: 3px solid #BAFFDF;
        padding-bottom: 10px;
        margin-bottom: 25px;
        font-size: 1.4rem;
    }

    /* Alertas de estado */
    .alerta-exito {
        background-color: #BAFFDF;
        color: #1a2533; /* Azul marino más oscuro para contraste */
        padding: 15px;
        border-radius: 6px;
        margin-bottom: 20px;
        font-weight: bold;
        border-left: 5px solid #344966;
    }

    .alerta-info {
        background-color: #f0f2f5;
        color: #949396;
        padding: 20px;
        border-radius: 6px;
        text-align: center;
        font-size: 1.1rem;
        border: 1px dashed #ABA8B2;
    }

    /* Estilos de formularios */
    .formulario-tarjeta {
        background-color: #fbfbfb;
        padding: 25px;
        border-radius: 8px;
        border: 1px solid #e0e0e0;
        margin-bottom: 25px;
    }

    .form-label {
        font-weight: 600;
        margin-bottom: 10px;
        display: block;
        color: #344966;
    }

    .form-select {
        width: 100%;
        max-width: 600px;
        padding: 12px;
        border: 2px solid #ABA8B2;
        border-radius: 6px;
        font-size: 1rem;
        color: #333;
        outline: none;
        transition: border-color 0.3s ease;
        margin-bottom: 20px;
        background-color: #ffffff;
    }

    .form-select:focus {
        border-color: #344966; /* Azul marino al enfocar */
    }

    .btn-submit {
        background-color: #344966; /* Azul marino */
        color: #ffffff;
        border: none;
        padding: 12px 25px;
        border-radius: 6px;
        font-size: 1rem;
        font-weight: bold;
        cursor: pointer;
        transition: all 0.3s ease;
    }

    .btn-submit:hover {
        background-color: #949396; /* Gris al pasar el mouse */
        box-shadow: 0 4px 10px rgba(0,0,0,0.15);
    }
</style>

<div class="modulo-justificantes">
<?php
    if(isset($_POST['guardar'])){
    $id = $_POST['idJ'];
    $alumno = $_POST['idA'];
    $fechaFalta = $_POST['fechaF'];
    $estadoActualizado = $_POST['estadoActualizado'];

    $obj -> modificarEstadoJustificante($estadoActualizado, $id);

    if($estadoActualizado == 'Aceptada'){
        $estadoActualizadoFalta = 'Justificada';

        $matriculas = $obj -> consultarTodasMatriculasEspecificas($alumno);

        if($matriculas && $matriculas->num_rows > 0){
            while($matricula = $matriculas -> fetch_assoc()){
                $idM = $matricula['id'];
                $obj -> modificarEstadoFalta($estadoActualizadoFalta, $idM, $fechaFalta);
            }
        }
    }

    echo "<div class='alerta-exito'>✅ Justificante y faltas actualizadas con éxito.</div>";    
}

    $justificantes = $obj -> consultarJustificantesEnEspera();

    if($justificantes && $justificantes -> num_rows == 0){
        echo "<div class='alerta-info'>📭 No hay solicitudes de justificantes pendientes por el momento.</div>";
    } else {
    ?>
        <h3 class="titulo-seccion">Aceptar o rechazar solicitud de justificante</h3>

        <div class="formulario-tarjeta">
            <form action="" method="post">
                <label class="form-label">Seleccione la solicitud de justificante a revisar:</label>
                
                <select name="datosJustificante" class="form-select" required>
                    <?php
                        while($justificante = $justificantes -> fetch_assoc()){
                            $alumnos = $obj -> consultarAlumnosPorID($justificante['idAlumno']);

                            while($alumno = $alumnos -> fetch_assoc()){
                                $paquete = $justificante['id'] . "|" . $justificante['idAlumno'] . "|". $justificante['fechaFalta'];
                                
                                echo "<option value='".$paquete."'>"
                                     .$alumno['nombre']." ".$alumno['apellidos']." — "
                                     .$justificante['fechaFalta']." — "
                                     .$justificante['estado'].
                                     "</option>";
                            }
                        }
                    ?>
                </select>
                <br>
                <input type="submit" name="editarEstado" value="Editar estado" class="btn-submit">
            </form>
        </div>

    <?php
    }

    if(isset($_POST['editarEstado'])){
        $datosDesarmados = explode("|", $_POST['datosJustificante']);
        $idJustificante = $datosDesarmados[0];
        $idAlumno = $datosDesarmados[1];
        $fechaFalta = $datosDesarmados[2];
    ?>
        <h3 class="titulo-seccion" style="margin-top: 30px;">Resolución de la solicitud</h3>
        
        <div class="formulario-tarjeta" style="border-left: 5px solid #BAFFDF;">
            <form action="" method="post">
                <label class="form-label">Edite el estado de la solicitud del justificante:</label>
                
                <select name="estadoActualizado" class="form-select" required>
                    <option value="Aceptada">Aceptada</option>
                    <option value="Rechazada">Rechazada</option>
                </select>
                <br>
                
                <input type="hidden" name="idJ" value="<?php echo $idJustificante; ?>">
                <input type="hidden" name="idA" value="<?php echo $idAlumno; ?>">
                <input type="hidden" name="fechaF" value="<?php echo $fechaFalta; ?>">
                
                <input type="submit" name="guardar" value="Guardar cambios" class="btn-submit">
            </form>
        </div>
    <?php
    }
    ?>

</div>