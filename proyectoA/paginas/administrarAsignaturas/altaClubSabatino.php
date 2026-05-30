<?php
require_once("../conexiones/sentencias.php");//Se llaman las sentencias
$obj = new objeto();//Se instancia objeto
$profesores = $obj -> consultarprofesores();//Realiza sentencia de consulta

if($profesores && $profesores -> num_rows == 0){//Si no hay resultados de la consulta...
    echo "No hay profesores disponibles.";//Mensaje
}else{
?>
<form action="" method="post">
    <!--Campo validado para unicamente permitir ingresar letras-->
    Nombre del curso sabatino: <br><br><input type="text" name="nombre" pattern="[A-Za-zÁÉÍÓÚáéíóúñÑ ]+" required><br><br>
    Seleccione el profesor para el curso sabatino: <br><br>
    <select name="idProfesor" required>
        <?php

            while($profesor = $profesores -> fetch_assoc()){//Se itera sobre los resultados de la consulta
                //Se muestran los resultados en forma de options para el select
                echo "<option value='".$profesor['id']."'>".$profesor['nombre']." ".$profesor['apellidos']."</option>";
            }
        ?>
    </select><br><br>
    <input type="submit" name="darAlta" value="Dar de alta">
</form>
<?php
}

if(isset($_POST['darAlta'])){//Se esta seleccionado el boton "Dar de alta"
    require_once("../conexiones/sentencias.php");//Se llaman sentencias
    $obj = new objeto();//Se instancia objeto
    $nombre = $_POST['nombre'];//Se guarda nombre del club
    $profesor = $_POST['idProfesor'];//Se guarda id del profesor asignado

    $obj -> altaCursoSabatino($profesor, $nombre);//Se ejecuta sentencia de alta con datos anteriores
    echo "Curso sabatino dado de alta.";//Mensaje de exito
}

?>