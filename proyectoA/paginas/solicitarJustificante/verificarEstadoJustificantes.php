<h3>Verificar estado de justificantes</h3>
<?php
require_once("../conexiones/sentencias.php");
$obj = new objeto();
$justificantes = $obj -> consultarEstadoDeJustificantes($_SESSION['idUsuario']);

if($justificantes && $justificantes -> num_rows == 0){
    echo "No hay solicitudes de justificante.";
}else{
?>
<form action="" method="post">
    <?php
        while($justificante = $justificantes -> fetch_assoc()){
            echo "Falta a justificar: ".$justificante['fechaFalta']." — ".$justificante['estado']."<br>";
        }
    ?>
</form>
<?php
}
?>