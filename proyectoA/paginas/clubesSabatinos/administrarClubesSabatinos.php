<?php 
session_start();

if(!isset($_SESSION['idUsuario'])){
    header("Location: ../index.html");
    exit();
}

header("Cache-Control: no-cache, no-store, must-revalidate");
header("Pragma: no-cache");
header("Expires: 0");

// Revisamos en la mochila si traemos nuestro gafete de "Rol". Si no, le ponemos "Alumno".
$rol_usuario = isset($_SESSION['rol']) ? $_SESSION['rol'] : 'Alumno';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Clubes Sabatinos - Alumno</title>
    
    <style>
        /* Limpiamos la mesa de trabajo quitando márgenes feos */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        /* "body" es la pantalla completa. La pintamos de nuestro gris favorito */
        body {
            display: flex;
            height: 100vh;
            background-color: #C3C3C3; 
            color: #344966; /* Letras azul marino para que se lean bien */
            overflow: hidden;
        }

        /* --- EL MENÚ DE LA IZQUIERDA (LA BARRA AZUL) --- */
        .sidebar {
            width: 280px;
            background-color: #344966; 
            color: white;
            display: flex;
            flex-direction: column;
            box-shadow: 4px 0 15px rgba(0,0,0,0.1);
            z-index: 10;
        }

        /* El cuadrito de hasta arriba del menú con el título */
        .sidebar-header {
            padding: 25px 20px;
            text-align: center;
            background-color: #27374D; /* Un azul un poquitín más oscuro */
            border-bottom: 3px solid #BAFFDF; /* ¡La rayita de color menta que se ve genial! */
        }

        .sidebar-header h2 {
            font-size: 1.3rem;
            letter-spacing: 1px;
            color: #ffffff;
        }

        /* Aquí guardamos los botones del menú */
        .sidebar nav {
            flex: 1;
            padding-top: 20px;
            overflow-y: auto;
        }

        /* Le quitamos los puntitos de lista a nuestras opciones */
        .sidebar ul { list-style: none; }
        .sidebar ul li { width: 100%; }

        /* ¡Así decoramos los botones! */
        .sidebar ul li a {
            display: block;
            padding: 15px 25px;
            color: #ffffff;
            text-decoration: none; /* Le quitamos la rayita de abajo a las palabras */
            font-size: 1.05rem;
            border-left: 5px solid transparent;
            transition: all 0.3s ease; /* Para que cuando cambie de color, lo haga despacito */
        }

        /* Si le haces cosquillas al botón con el ratoncito, ¡cambia a color gris y menta! */
        .sidebar ul li a:hover {
            background-color: #ABA8B2; 
            color: #344966; 
            border-left: 5px solid #BAFFDF; 
        }

        /* --- LA CAJA GIGANTE DE LA DERECHA --- */
        .main-wrapper {
            flex: 1;
            display: flex;
            flex-direction: column;
            width: calc(100% - 280px);
        }

        /* --- LA BARRA DEL TECHO (BLANCA) --- */
        .topbar {
            height: 80px;
            background-color: #ffffff;
            display: flex;
            align-items: center;
            justify-content: space-between; /* Manda una cosa a la izq y otra a la der */
            padding: 0 40px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.05);
            z-index: 5;
        }

        .header-info h3 {
            color: #344966;
            font-size: 1.3rem;
        }

        /* ¡Tu etiqueta con tu rol! */
        .badge-rol {
            background-color: #BAFFDF; /* Color menta */
            color: #344966;
            padding: 3px 10px;
            border-radius: 15px; /* Super redondito */
            font-size: 0.8rem;
            font-weight: bold;
            text-transform: uppercase;
        }

        /* --- EL BOTÓN MÁGICO PARA REGRESAR --- */
        .btn-regresar {
            background-color: #949396; 
            color: #ffffff;
            border: none;
            padding: 10px 20px;
            border-radius: 5px;
            font-size: 1rem;
            font-weight: bold;
            cursor: pointer; /* Hace que tu cursor sea una manita 👆 */
            transition: all 0.3s ease;
        }

        /* ¡Y si lo tocas con el mouse se pone azul oscuro! */
        .btn-regresar:hover {
            background-color: #344966; 
            color: #BAFFDF; 
            box-shadow: 0 4px 10px rgba(0,0,0,0.15);
        }

        /* --- EL CUADERNO DONDE HACEMOS LA TAREA --- */
        .content-area {
            flex: 1;
            padding: 40px;
            overflow-y: auto;
        }

        /* Es el cuadro blanco central gigante donde se cargan los formularios */
        .php-container {
            background-color: #ffffff;
            padding: 35px;
            border-radius: 10px;
            box-shadow: 0 6px 20px rgba(0,0,0,0.08);
            min-height: 500px;
            border-top: 5px solid #344966; /* Un sombrerito azul marino */
        }
    </style>
</head>
<body>

    <aside class="sidebar">
        <header class="sidebar-header">
            <h2>CLUBES SABATINOS</h2>
        </header>
        <nav>
            <ul>
                <!--lista de opciones, menu de la izquierda-->
                <li><a href="?opc=asistenciasSabatinos">📅 Mis asistencias</a></li>
                <li><a href="?opc=registroSabatino">⚽ Inscribirme a un club</a></li>
            </ul>
        </nav>
    </aside>

    <div class="main-wrapper">
        
        <header class="topbar">
            <div class="header-info">
                <h3>Actividades de Fin de Semana</h3>
                <span class="badge-rol">Rol: <?php echo htmlspecialchars($rol_usuario); ?></span>
            </div>
            
            <button class="btn-regresar" onclick="window.location.href='../alumno.php'">
                ⬅️ Regresar
            </button>
        </header>

        <main class="content-area">
            
            <div class="php-container">
                <?php
                // ¡AQUÍ DESPIERTA EL CEREBRO DE LA PÁGINA (PHP)! 🧠⚡
                
                // El cerebro pregunta: "¿El alumno hizo clic en algún botón del menú?"
                if (isset($_GET['opc'])) {
                    
                    // Switch es como un maquinista de tren. Depende a dónde quieras ir, cambia las vías.
                    switch ($_GET['opc']) {
                        
                        // Si le diste clic a inscribirte, ¡carga este archivo!
                        case 'registroSabatino':
                            include("registroSabatino.php"); 
                            break; // Frena el tren aquí.
                        
                        // Si le diste clic a ver si fuiste al club, ¡carga este otro!
                        case 'asistenciasSabatinos':
                            include("asistenciasSabatinos.php"); 
                            break; 
                            
                        // Si hay un error, nos avisa con letras rojas.
                        default:
                            echo "<h3 style='color:#e74c3c;'>Opción no válida.</h3>";
                            break;
                    }
                } else {
                    // Si apenas entraste a la página y no has tocado nada, el cerebro te saluda:
                    echo "<h3 style='color: #344966;'>¡Bienvenido a tus Clubes Sabatinos! 🏀🎸</h3>
                          <hr style='border: 1px solid #ABA8B2; margin: 15px 0;'>
                          <p style='color: #949396;'>👈 Haz clic en el menú azul para revisar tus faltas o inscribirte a un nuevo club divertido.</p>";
                }
                ?>
            </div>

        </main>
    </div>
<script>
window.addEventListener("pageshow", function(event) {//Fuerza el cargado de la pagina principal si el evento de retroceso se ejecuta una vez la sesion fue cerrada
    if (event.persisted) {
        window.location.reload();
    }
});
</script>
</body>
</html>