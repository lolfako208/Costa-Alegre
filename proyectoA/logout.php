<?php
    session_start();//Se inicia la sesion
    $_SESSION = array();//Se asigna a un array vacio
    session_destroy();//Se destruye la sesion actual
    header("Location: index.html");//Y se redirige al usuario a la pagina principal
    exit();//Se cierra la pagina actual
?>