<?php 
session_start();//Se activa sesion actual

if(!isset($_SESSION['idUsuario'])){//Si no hay un id registrado (no hay sesion activa)...
    header("Location: ../index.html");//Se redirige directamente a pantalla principal
    exit();//Se cierra pagina actual
}

//Evita regresar a controles restringidos despues de cerrar sesion
header("Cache-Control: no-cache, no-store, must-revalidate");
header("Pragma: no-cache");
header("Expires: 0");

// Recuperamos el rol para mantener la consistencia con el menú principal
$rol_usuario = isset($_SESSION['rol']) ? $_SESSION['rol'] : 'Administrador';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Administrar Asignaturas</title>
    <style>
        /* Restablecimiento general */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        /* Estructura principal tipo Dashboard */
        body {
            display: flex;
            height: 100vh;
            background-color: #C3C3C3; /* Gris  para el fondo */
            color: #344966; /* Azul marino */
            overflow: hidden;
        }

        /* BARRA LATERAL */
        .sidebar {
            width: 280px;
            background-color: #344966; /* Azul marino */
            color: white;
            display: flex;
            flex-direction: column;
            box-shadow: 4px 0 15px rgba(0,0,0,0.1);
            z-index: 10;
        }

        .sidebar-header {
            padding: 25px 20px;
            text-align: center;
            background-color: #27374D; /* Un tono un poco más oscuro para el logo */
            border-bottom: 3px solid #BAFFDF; 
        }

        .sidebar-header h2 {
            font-size: 1.3rem;
            letter-spacing: 1px;
            color: #ffffff;
        }

        .sidebar nav {
            flex: 1;
            padding-top: 20px;
            overflow-y: auto;
        }

        .sidebar ul {
            list-style: none;
        }

        .sidebar ul li {
            width: 100%;
        }

        /* Corregido: <a> dentro de <li> */
        .sidebar ul li a {
            display: block;
            padding: 15px 25px;
            color: #ffffff;
            text-decoration: none;
            font-size: 1.05rem;
            border-left: 5px solid transparent;
            transition: all 0.3s ease;
        }

        .sidebar ul li a:hover {
            background-color: #ABA8B2; /* Gris de tu paleta */
            color: #344966; /* Texto azul marino */
            border-left: 5px solid #BAFFDF; /* Resalte color menta */
        }

        /* --- CONTENEDOR DERECHO (TOPBAR + MAIN) --- */
        .main-wrapper {
            flex: 1;
            display: flex;
            flex-direction: column;
            width: calc(100% - 280px);
        }

        /* --- BARRA SUPERIOR (TOPBAR) --- */
        .topbar {
            height: 80px;
            background-color: #ffffff;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 40px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.05);
            z-index: 5;
        }

        .header-info {
            display: flex;
            flex-direction: column;
            gap: 5px;
        }

        .header-info h3 {
            color: #344966;
            font-size: 1.3rem;
        }

        .badge-rol {
            background-color: #BAFFDF;
            color: #344966;
            padding: 3px 10px;
            border-radius: 15px;
            font-size: 0.8rem;
            font-weight: bold;
            text-transform: uppercase;
            align-self: flex-start;
        }

        /* --- BOTÓN REGRESAR --- */
        .btn-regresar {
            background-color: #949396; /* Gris oscuro de tu paleta */
            color: #ffffff;
            border: none;
            padding: 10px 20px;
            border-radius: 5px;
            font-size: 1rem;
            font-weight: bold;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .btn-regresar:hover {
            background-color: #344966; /* Cambia a azul marino */
            color: #BAFFDF; /* Texto menta */
            box-shadow: 0 4px 10px rgba(0,0,0,0.15);
        }

        /* --- ÁREA DE TRABAJO (MAIN CONTENT) --- */
        .content-area {
            flex: 1;
            padding: 40px;
            overflow-y: auto;
        }

        .php-container {
            background-color: #ffffff;
            padding: 35px;
            border-radius: 10px;
            box-shadow: 0 6px 20px rgba(0,0,0,0.08);
            min-height: 500px;
            border-top: 5px solid #344966; /* Detalle superior azul marino */
        }
    </style>
</head>
<body>

    <aside class="sidebar">
        <header class="sidebar-header">
            <h2>MÓDULO ASIGNATURAS</h2>
        </header>
        <nav>
            <ul>
                <li><a href="?opc=altaasignatura">📚 Alta de asignatura</a></li>
                <li><a href="?opc=altaClubSabatino">⚽ Alta de club sabatino</a></li>
                <li><a href="?opc=altacurso">🏫 Agregar curso</a></li>
                <li><a href="?opc=agregarciclo">📅 Agregar ciclo escolar</a></li>
                <li><a href="?opc=asignarProfesor">👨‍🏫 Asignar profesor</a></li>
                <li><a href="?opc=asignarHorarios">⏰ Asignar horario</a></li>
                <li><a href="?opc=modificarasignatura">✏️ Modificar curso</a></li>
                <li><a href="?opc=bajaasignatura">❌ Baja de curso</a></li>
            </ul>
        </nav>
    </aside>

    <div class="main-wrapper">
        
        <header class="topbar">
            <div class="header-info">
                <h3>Gestión de Asignaturas</h3>
                <!--htmlspecialchars protege de inyeccion sql o js-->
                <span class="badge-rol">Rol: <?php echo htmlspecialchars($rol_usuario); ?></span>
            </div>
            
            <!--Al hacer clic en "Regresar", se cambia la locacion actual por la pantalla inicial del rol-->
            <button class="btn-regresar" onclick="window.location.href='../administrador.php'">
                 Regresar
            </button>
        </header>

        <main class="content-area">
            
            <div class="php-container">
                <?php
                //Logica para cambiar a menu secundario
                if (isset($_GET['opc'])) {
                    switch ($_GET['opc']) {
                        case 'altaasignatura':
                            include("formularioaltaasignatura.php");
                            break;  

                        case 'altaClubSabatino':
                            include("altaClubSabatino.php");
                            break;

                        case 'altacurso':
                            include("altacurso.php");
                            break;

                        case 'agregarciclo':
                            include("cicloescolar.php");
                            break;

                        case 'asignarProfesor':
                            include("asignarProfesor.php");
                            break;

                        case 'asignarHorarios':
                            include("asignarHorarios.php");
                            break;

                        case 'modificarasignatura':
                            include("modificarasignatura.php");
                            break;

                        case 'bajaasignatura':
                            include("bajaasignatura.php");
                            break;

                        default:
                            echo "<h3 style='color:#e74c3c;'>Opción no válida.</h3>";
                            break;
                    }
                } else {
                    // Mensaje de inicio del submódulo
                    echo "<h3 style='color: #344966;'>Bienvenido al panel de Asignaturas y Cursos</h3>
                          <hr style='border: 1px solid #ABA8B2; margin: 15px 0;'>
                          <p style='color: #949396;'>👈 Selecciona una opción del menú lateral para comenzar. Aquí se cargarán los formularios correspondientes.</p>";
                }
                ?>
            </div>

        </main>
    </div>
<script>
window.addEventListener("pageshow", function(event) {//Fuerza el cargado de la pagina principal si el evento de retroceso se ejecuta una vez la sesion fue cerrada
    if (event.persisted) {
        window.location.reload();//Recarga la pagina principal en vez de regresar a pagina restringida
    }
});
</script>
</body>
</html>