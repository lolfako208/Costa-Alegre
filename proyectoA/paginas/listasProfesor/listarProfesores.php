<?php
require_once("../conexiones/sentencias.php");
$obj = new objeto();
$profesores = $obj->consultarprofesores();

if($profesores && $profesores -> num_rows == 0){
    echo "No hay profesores registrados.";
}else{
?>
<form action="" method="post">
    <h3>PROFESORES DEL CENTRO</h3>
<?php 
        while($profesor = $profesores->fetch_assoc()){
            echo $profesor['nombre']." ".$profesor['apellidos']."<br>";
        }
echo "</form>";
}
?>