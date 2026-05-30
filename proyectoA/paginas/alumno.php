<?php 
// ¡Prendemos la memoria del sistema! Así la compu no se olvida de que ya entraste.
session_start(); 

if(!isset($_SESSION['idUsuario'])){
    header("Location: ../index.html");
    exit();
}

header("Cache-Control: no-cache, no-store, must-revalidate");
header("Pragma: no-cache");
header("Expires: 0");

// Buscamos tu gafete de "Rol". Si por alguna razón no lo traes, te ponemos "Alumno" de cariño.
$rol_usuario = isset($_SESSION['rol']) ? $_SESSION['rol'] : 'Alumno';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inicio - <?php echo $rol_usuario; ?></title>
    
    <style>
        /* Le quitamos los espacios feos para empezar con una hoja limpiecita */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        /* "body" es tooooda la pantalla. La pintamos de gris clarito para no cansarte la vista */
        body {
            background-color: #C3C3C3;
            color: #344966; /* Un color azul marino muy elegante para las letras */
            display: flex;
            flex-direction: column;
            min-height: 100vh; /* Le decimos que ocupe toda la pantalla de arriba a abajo */
        }

        /* --- EL TECHO DE NUESTRA PÁGINA (EL ENCABEZADO) --- */
        header {
            background-color: #344966; /* Lo pintamos de azul marino */
            color: #ffffff; /* Letras blancas para que resalten como estrellas */
            padding: 20px 40px;
            display: flex;
            justify-content: space-between; /* Pone el título de un lado y el botón del otro */
            align-items: center;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2); /* ¡Una sombrita para que parezca que flota! */
        }

        /* Una cajita invisible para acomodar tu nombre y tu gafete */
        .header-info {
            display: flex;
            flex-direction: column;
            gap: 8px; /* Un pequeño espacio entre los dos para que no se apachurren */
        }

        .header-info h2 {
            font-size: 1.5rem;
            letter-spacing: 1px;
            color: #ffffff;
        }

        /* ¡TU GAFETE DE ALUMNO! */
        .badge-rol {
            background-color: #BAFFDF; /* Color menta muy refrescante */
            color: #344966; /* Letras azules */
            padding: 4px 12px;
            border-radius: 20px; /* Bordes muy redonditos, como un huevito */
            font-size: 0.85rem;
            font-weight: bold;
            text-transform: uppercase; /* Pone todas las letras en MAYÚSCULAS */
            align-self: flex-start; 
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }

        /* --- EL BOTÓN PARA IRTE A DESCANSAR (CERRAR SESIÓN) --- */
        .btn-logout {
            background-color: #949396; /* Color gris de tu paleta mágica */
            color: #ffffff;
            border: none;
            padding: 10px 20px;
            border-radius: 5px;
            font-size: 1rem;
            font-weight: bold;
            cursor: pointer; /* Cuando pasas el ratoncito, se vuelve una manita 👆 */
            transition: all 0.3s ease; /* Hace que el cambio de color sea suavecito, no de golpe */
        }

        /* ¿Qué pasa si le haces cosquillas al botón con el ratoncito? ¡Cambia de color! */
        .btn-logout:hover {
            background-color: #ABA8B2; /* Un gris más clarito */
            color: #344966;
            box-shadow: 0 2px 8px rgba(0,0,0,0.2);
        }

        /* --- EL PATIO DE JUEGOS (DÓNDE VAN LAS TARJETAS) --- */
        main {
            flex: 1;
            display: flex;
            justify-content: center; /* Pone todo bien centradito en medio de la pantalla */
            align-items: center;
            padding: 40px;
        }

        /* Es la cajita gigante que guarda todas las tarjetas juntas */
        ul {
            list-style: none; /* Le quitamos los puntitos aburridos a la lista */
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); /* ¡Magia pura para que se acomoden solas! */
            gap: 30px; /* Espacio para que las tarjetas no se empujen entre ellas */
            width: 100%;
            max-width: 1000px;
        }

        /* --- LAS CARTAS MÁGICAS (TUS BOTONES GRANDES) --- */
        li a {
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            background-color: #ffffff; /* Tarjeta de color blanco limpiecito */
            color: #344966;
            text-decoration: none; /* Le quitamos la rayita de abajo al texto */
            padding: 50px 20px;
            border-radius: 10px; /* Esquinas un poquito redonditas */
            font-size: 1.3rem;
            font-weight: bold;
            text-align: center;
            box-shadow: 0 6px 15px rgba(0, 0, 0, 0.1); /* Sombrita suave */
            transition: all 0.3s ease; /* Movimiento suave como plastilina */
            border-bottom: 6px solid #ABA8B2; /* Una base gris abajo para que se vea en 3D */
        }

        /* Cuando pasas el ratoncito por encima de la tarjeta... ¡Brilla y salta! ✨ */
        li a:hover {
            transform: translateY(-8px); /* ¡La tarjeta da un pequeño saltito hacia arriba! */
            background-color: #BAFFDF; /* Se pinta de color menta */
            color: #344966;
            border-bottom-color: #344966; /* La base se vuelve azul oscuro */
            box-shadow: 0 12px 25px rgba(0, 0, 0, 0.2); /* La sombra se hace más grande porque "subió" */
        }

        /* Los dibujitos grandotes (emojis) que van arriba de las palabras de la tarjeta */
        .icon {
            font-size: 2.5rem;
            margin-bottom: 15px;
        }
    </style>
</head>
<body>

    <header>
        <div class="header-info">
            <h2>BIENVENID@ ALUMN@</h2>
            <span class="badge-rol">Ingresastre como: <?php echo htmlspecialchars($rol_usuario); ?></span>
        </div>

        <form action="../logout.php" method="post">
            <button type="submit" class="btn-logout">Cerrar Sesión</button>
        </form>
    </header>

    <main>
        <ul>
            <li>
                <a href="administrarAsignaturasAlumno/administrarAsignaturasAlumno.php">
                    <span class="icon">📚</span>
                    Administrar Asignaturas
                </a>
            </li>
            
            <li>
                <a href="solicitarJustificante/administrarJustificantesAlumno.php">
                    <span class="icon">📝</span>
                    Administrar Justificantes
                </a>
            </li>
            
            <li>
                <a href="clubesSabatinos/administrarClubesSabatinos.php">
                    <span class="icon">⚽</span>
                    Clubes Sabatinos
                </a>
            </li>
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