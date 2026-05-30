<?php
require_once("../conexiones/sentencias.php");
$obj = new objeto();
$ciclosEscolares = $obj->consultarCiclosEscolares();//Consulta ciclos escolares
$asignaturas = $obj->consultarasignaturas();//Consulta asignaturas

if(($asignaturas && $asignaturas -> num_rows == 0) || ($ciclosEscolares && $ciclosEscolares -> num_rows == 0)){//Si no hay ciclos o asignaturas registradas...
	echo "Antes de registrar un curso, asegurese de que existan asignaturas y ciclos escolares.";
}else{
?>
<form action="" method="post">
    <!--Campo validado para solo admitir un numero, maximo el 6.-->
    Semestre: <input type="number" step="1" name="semestre" min="1" max="6" required>
    <!--Campos validados para solo admitir un caracter, entre a A y la G mayuscula-->
    Grupo: <input type="text" name="grupo" pattern="[A-G]" maxlength="1" required>
    Asignaturas: 
    <select name="idAsignatura" required>
		<?php
			while($registro = $asignaturas -> fetch_assoc()){//Se itera sobre los resultados de consultar las asignatuas
				echo "<option value = '".$registro["id"]."'>".$registro["nombre"]."</option>";//Se muestran resultados en options
			}
		?>
	</select>

    Ciclos: 
    <select name="idCiclo" required>
		<?php
			while($registro = $ciclosEscolares -> fetch_assoc()){//Lo mismo pero con los ciclos
				echo "<option value = '".$registro["id"]."'>".$registro["fechaInicio"]." / ".$registro["fechaFin"]."</option>";
			}
		?>
	</select>
    <input type="submit" name="darAlta" value="Dar de alta">
</form>

<?php
}

if(isset($_POST['darAlta'])){//Si se selecciono el boton "Dar de alta"...
    //Se guardan todos los datos anteriores
    $asignatura = $_POST['idAsignatura'];
    $ciclo = $_POST['idCiclo'];
    $semestre = $_POST['semestre'];
    $grupo = $_POST['grupo'];
    //Se hacen validaciones con sentencias
    require_once("../conexiones/sentencias.php");
    $obj = new objeto();

    $validacion = $obj -> validarCursoExistente($semestre, $grupo, $asignatura, $ciclo);

    if($validacion && $validacion -> num_rows > 0){//Si ya existe un curso igual...
        echo "<label style='color: #FF0000;'>EL CURSO INGRESADO YA ESTA REGISTRADO.</label>";
    }else{
        //Se ejecuta sentencia de alta
        $obj->altaCurso($asignatura, $ciclo, $semestre, $grupo);
        echo "Curso agregado con exito";
        //Se redirige a menu secundario para evitar que el usuario guarde multiples veces el curso
        echo "<script>
        setTimeout(function() {
            window.location.href = 'administrarAsignaturas.php';
        }, 1000); // 3000 milisegundos equivalen a 3 segundos
        </script>";
        exit();//Se cierra formulario actual
    }

}

?>