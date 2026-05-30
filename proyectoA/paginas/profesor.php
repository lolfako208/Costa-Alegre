<?php 

session_start();

if(!isset($_SESSION['idUsuario'])){
    header("Location: ../index.html");
    exit();
}

header("Cache-Control: no-cache, no-store, must-revalidate");
header("Pragma: no-cache");
header("Expires: 0");

$rol_usuario = isset($_SESSION['rol']) ? $_SESSION['rol'] : 'Profesor';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inicio - <?php echo $rol_usuario; ?></title>
    
    <style>
        /* para que la pantalla principal no tenga cosas basura */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        /* ponemos la pantalla color gris */
        body {
            background-color: #C3C3C3;
            color: #344966; /* Azul marino */
            display: flex;
            flex-direction: column;
            min-height: 100vh; /* Para que ocupe la pantalla de arriba a abajo */
        }

        /* el encabezado */
        header {
            background-color: #344966; /* Lo pintamos de azul marino */
            color: #ffffff; /* Letras blancas */
            padding: 20px 40px;
            display: flex;
            justify-content: space-between; /* hace que el titulo este a la izquierada y el botton de salir a la derecha*/
            align-items: center;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2); /* para que se ilumine el boton */
        }

        /* Una caja invisible para acomodar el título */
        .header-info {
            display: flex;
            flex-direction: column;
            gap: 8px; /* un espacio para que no se amontonen */
        }

        .header-info h2 {
            font-size: 1.5rem;
            letter-spacing: 1px;
            color: #ffffff;
        }

        /* ¡EL GAFETE DEL MAESTRO! */
        .badge-rol {
            background-color: #BAFFDF; /* Nuestro color menta especial */
            color: #344966; 
            padding: 4px 12px;
            border-radius: 20px; /* Muy redondito como una pastilla */
            font-size: 0.85rem;
            font-weight: bold;
            text-transform: uppercase; 
            align-self: flex-start; 
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }

        /* --- EL BOTÓN PARA IR A LA SALA DE MAESTROS (CERRAR SESIÓN) --- */
        .btn-logout {
            background-color: #949396; /* Gris oscuro */
            color: #ffffff;
            border: none;
            padding: 10px 20px;
            border-radius: 5px;
            font-size: 1rem;
            font-weight: bold;
            cursor: pointer; /* La flexa cambia a una 👆 */
            transition: all 0.3s ease; /* Para que cambie de color como magia lenta */
        }

        /* Cuando el mouse toca el botón, se ilumina */
        .btn-logout:hover {
            background-color: #ABA8B2; /* Un gris más claro */
            color: #344966;
            box-shadow: 0 2px 8px rgba(0,0,0,0.2);
        }

        /* BOTONES GRANDES */
        main {
            flex: 1;
            display: flex;
            flex-direction: column;
            align-items: center;
            padding: 40px;
        }

        /* Es la caja que acomoda todas las tarjetas solas */
        ul {
            list-style: none; /* Le borramos los puntos feos */
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); 
            gap: 30px; /* Para que las tarjetas no se peguen */
            width: 100%;
            max-width: 1000px;
            margin-bottom: 40px; /* Espacio abajo por si sale el formulario sabatino */
        }

        /* --- LAS TARJETAS MÁGICAS --- */
        li a {
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            background-color: #ffffff; /* Tarjetas muy blanquitas */
            color: #344966;
            text-decoration: none; /* Sin la rayita aburrida debajo del texto */
            padding: 50px 20px;
            border-radius: 10px;
            font-size: 1.2rem;
            font-weight: bold;
            text-align: center;
            box-shadow: 0 6px 15px rgba(0, 0, 0, 0.1); 
            transition: all 0.3s ease; 
            border-bottom: 6px solid #ABA8B2; /* Una base gris para que se vea en 3D */
        }

        /* animacion de cuando pasan el mouse por encima */
        li a:hover {
            transform: translateY(-8px); /* Brinca hacia arriba */
            background-color: #BAFFDF; /* Se pinta de menta */
            color: #344966;
            border-bottom-color: #344966; /* La base se pone azul oscuro */
            box-shadow: 0 12px 25px rgba(0, 0, 0, 0.2); 
        }

        /* Los emojis grandotes que van en cada tarjeta */
        .icon {
            font-size: 2.5rem;
            margin-bottom: 15px;
        }

        /* --- LA HOJA DONDE EL PROFE TOMA ASISTENCIA SABATINA --- */
        .php-container {
            width: 100%;
            max-width: 1000px;
            background-color: #ffffff;
            padding: 35px;
            border-radius: 10px;
            box-shadow: 0 6px 20px rgba(0,0,0,0.08);
            border-top: 5px solid #344966; 
        }
    </style>
</head>
<body>

    <header>
        <div class="header-info">
            <h2>BIENVENID@ PROFESOR@</h2>
            <span class="badge-rol">Rol: <?php echo htmlspecialchars($rol_usuario); ?></span>
        </div>

        <form action="../logout.php" method="post">
            <button type="submit" class="btn-logout">Cerrar Sesión</button>
        </form>
    </header>

    <main>
        <ul>
            <li>
                <a href="listasProfesor/listas.php">
                    <span class="icon">📋</span>
                    Listas
                </a>
            </li>
            
            <li>
                <a href="administrarCalificacionesProfesor/administrarCalificacionesProfesor.php">
                    <span class="icon">💯</span>
                    Administrar Calificaciones
                </a>
            </li>
            
            <li>
                <a href="administrarFaltasProfesor/administrarFaltasProfesor.php">
                    <span class="icon">🚫</span>
                    Administrar Faltas
                </a>
            </li>

            <?php
                // ¡EL CEREBRO EMPIEZA A BUSCAR COSAS (PHP)! 🧠
                require_once("./conexiones/sentencias.php");
                $obj = new objeto();
                
                // Le preguntamos a la base de datos: "¿Este maestro da clases los sábados?"
                $resultados = $obj -> consultarProfesorConSabatinos($_SESSION['idUsuario']);

                // Si la compu dice "¡Sí, sí da clases los sábados!" (resultados > 0)
                if($resultados && $resultados->num_rows > 0){
                    
                    // Va a poner una tarjeta extra por cada club que tenga asignado.
                    while($resultado = $resultados -> fetch_assoc()){
                        echo "
                        <li>
                            <a href='clubesSabatinos/administrarClubesSabatinosProfesor.php'>
                                <span class='icon'>⚽</span>
                                Poner asistencia en club sabatino
                            </a>
                        </li>";   
                    }
                }
            ?>
        </ul>
    </main>
<script>
window.addEventListener("pageshow", function(event) {//Fuerza el cargado de la pagina principal si el evento de retroceso se ejecuta una vez la sesion fue cerrada
    if (event.persisted) {
        window.location.reload();
    }
});
</script>
</body>
</html>