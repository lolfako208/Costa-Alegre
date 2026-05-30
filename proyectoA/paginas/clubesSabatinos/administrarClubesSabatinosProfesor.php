<?php 
// Iniciamos la sesión para saber quién entró a la página
session_start();

// Si el usuario no ha iniciado sesión, lo regresamos al inicio (login)
if(!isset($_SESSION['idUsuario'])){
    header("Location: ../index.html");
    exit();
}

// Estos trucos evitan que la página se quede guardada en la memoria caché
// Así, si cierran sesión y le dan "Atrás", no podrán ver la página
header("Cache-Control: no-cache, no-store, must-revalidate");
header("Pragma: no-cache");
header("Expires: 0");

// Guardamos el rol, por defecto asumimos que es Profesor
$rol_usuario = isset($_SESSION['rol']) ? $_SESSION['rol'] : 'Profesor';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Poner Asistencia Sabatinos - Profesor</title>
    
    <style>
        /* Estilo general del cuerpo de la página */
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f4f4f5;
            color: #344966;
            margin: 0;
            padding: 20px;
        }

        /* Diseño del botón para regresar */
        .btn-regresar {
            background-color: #949396;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 8px;
            font-weight: bold;
            cursor: pointer;
            margin-bottom: 20px;
            transition: 0.3s;
        }

        .btn-regresar:hover {
            background-color: #344966;
            color: #BAFFDF;
        }

        /* Diseño de las cajitas blancas donde van los formularios */
        .caja-formulario {
            background-color: #ffffff;
            max-width: 600px;
            margin: 0 auto 20px auto;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
            border-left: 6px solid #344966;
        }

        .caja-formulario h3 {
            margin-top: 0;
            color: #344966;
            border-bottom: 2px solid #BAFFDF;
            padding-bottom: 10px;
        }

        /* Estilo para las listas desplegables y campos de fecha */
        .input-estilo {
            width: 100%;
            padding: 12px;
            border: 2px solid #C3C3C3;
            border-radius: 8px;
            font-size: 1rem;
            color: #344966;
            margin-top: 10px;
            outline: none;
        }

        .input-estilo:focus {
            border-color: #BAFFDF;
        }

        /* Estilo general para los botones de enviar */
        .btn-accion {
            width: 100%;
            background-color: #344966;
            color: #BAFFDF;
            border: none;
            padding: 12px;
            border-radius: 8px;
            font-weight: bold;
            font-size: 1rem;
            cursor: pointer;
            margin-top: 20px;
            transition: 0.3s;
        }

        .btn-accion:hover {
            background-color: #27374D;
        }

        /* Mensaje de éxito cuando se guarda la asistencia */
        .alerta-exito {
            max-width: 600px;
            margin: 0 auto 20px auto;
            background-color: #BAFFDF;
            color: #1e3a2e;
            padding: 15px;
            border-radius: 8px;
            text-align: center;
            font-weight: bold;
        }
    </style>
</head>
<body>

    <button class="btn-regresar" onclick="window.location.href='../profesor.php'">
        ⬅️ Regresar al Panel
    </button>

<?php
// Nos conectamos a la base de datos
require_once("../conexiones/sentencias.php");
$obj = new objeto();

// Buscamos qué clubes tiene a su cargo este profe
$sabatinos = $obj -> consultarProfesorConSabatinos($_SESSION['idUsuario']);

// PASO 1: ELEGIR EL CLUB
if($sabatinos && $sabatinos -> num_rows == 0){
    echo "<div class='caja-formulario'><p>No tienes clubes sabatinos asignados.</p></div>";
}else{
?>
    <div class="caja-formulario">
        <h3>📋 Poner Asistencia</h3>
        <form action="" method="post">
            <label><strong>1. Seleccione un club:</strong></label>
            <select name="idSabatino" class="input-estilo" required>
                <option value="" disabled selected>-- Elige un club --</option>
                <?php
                    // Llenamos la lista con los clubes disponibles
                    while($sabatino = $sabatinos -> fetch_assoc()){
                        echo "<option value='".$sabatino['id']."'>".$sabatino['nombre']."</option>";
                    }
                ?>
            </select>
            <input type="submit" name="cargarAlumnos" value="Cargar alumnos" class="btn-accion">
        </form>
    </div>
<?php
}

// PASO 2: ELEGIR AL ALUMNO
// Si el profe ya le dio clic en "Cargar alumnos", buscamos quiénes están en ese club
if(isset($_POST['cargarAlumnos'])){
    $idSabatino = $_POST['idSabatino'];
    $inscripciones = $obj -> consultarAlumnosEnSabatino($idSabatino);

    if($inscripciones && $inscripciones -> num_rows == 0){
        echo "<div class='caja-formulario'><p style='color:red;'>No hay alumnos en el club seleccionado.</p></div>";
    }else{
?>
        <div class="caja-formulario">
            <form action="" method="post">
                <label><strong>2. Seleccione un alumno:</strong></label>
                <select name="idInscripcion" class="input-estilo" required>
                <option value="" disabled selected>-- Elige un alumno --</option>
                <?php
                    // Buscamos el nombre de cada alumno inscrito para ponerlo en la lista
                    while($inscripcion = $inscripciones -> fetch_assoc()){
                        $alumnos = $obj -> consultarAlumnosPorID($inscripcion['idAlumno']);

                        while($alumno = $alumnos -> fetch_assoc()){
                            echo "<option value='".$inscripcion['id']."'>👤 ".$alumno['nombre']." ".$alumno['apellidos']."</option>";
                        }
                    }
                ?>
                </select>
                <input type="submit" name="ponerAsistencia" value="Poner asistencia" class="btn-accion">
            </form>
        </div>
<?php
    }
}

// PASO 3: ELEGIR LA FECHA
// Si ya elegimos al alumno, ahora preguntamos qué día vino
if(isset($_POST['ponerAsistencia'])){
    $inscripcion = $_POST['idInscripcion'];    
?>
    <div class="caja-formulario">
        <form action="" method="post">
            <label><strong>3. Ingrese la fecha de la asistencia:</strong></label>
            <input type="date" name="asistencia" class="input-estilo" required>
            
            <input type="hidden" name="idInscripcion" value="<?php echo $inscripcion; ?>">
            
            <input type="submit" name="guardarAsistencia" value="💾 Guardar asistencia" class="btn-accion" style="background-color: #1abc9c; color: white;">
        </form>
    </div>
<?php
}

// PASO 4: GUARDAR EN LA BASE DE DATOS
// Cuando le dan al botón verde de guardar, mandamos la información
if(isset($_POST['guardarAsistencia'])){
    $inscripcion = $_POST['idInscripcion'];
    $asistencia = $_POST['asistencia'];
    
    $obj -> guardarAsistenciaSabatino($inscripcion, $asistencia);
    
    // Mostramos un mensaje bonito de que todo salió bien
    echo "<div class='alerta-exito'>✅ Asistencia guardada con éxito.</div>";
}
?>

<script>
window.addEventListener("pageshow", function(event) {
    if (event.persisted) {
        window.location.reload();
    }
});
</script>

</body>
</html>