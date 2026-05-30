<?php 
// ¡Iniciamos sesión para mantener la seguridad del aula virtual!
session_start();

if(!isset($_SESSION['idUsuario'])){
    header("Location: .../index.html");
    exit();
}

header("Cache-Control: no-cache, no-store, must-revalidate");
header("Pragma: no-cache");
header("Expires: 0");

// Identificamos quién está mirando las listas.
$rol_usuario = isset($_SESSION['rol']) ? $_SESSION['rol'] : 'Profesor';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Listas Generales - Sistema Escolar</title>
    
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            display: flex;
            height: 100vh;
            background-color: #C3C3C3; 
            color: #344966;
            overflow: hidden;
        }

        /* --- BARRA LATERAL (SIDEBAR) --- */
        .sidebar {
            width: 280px;
            background-color: #344966; 
            color: white;
            display: flex;
            flex-direction: column;
            box-shadow: 4px 0 15px rgba(0,0,0,0.1);
            z-index: 10;
        }

        .sidebar-header {
            padding: 25px 20px;
            text-align: center;
            background-color: #27374D; 
            border-bottom: 3px solid #BAFFDF;
        }

        .sidebar nav {
            flex: 1;
            padding-top: 20px;
        }

        .sidebar ul { list-style: none; }

        .sidebar ul li a {
            display: block;
            padding: 15px 25px;
            color: #ffffff;
            text-decoration: none;
            font-size: 1.05rem;
            border-left: 5px solid transparent;
            transition: all 0.3s ease;
        }

        /* Efecto de selección en el menú */
        .sidebar ul li a:hover {
            background-color: #ABA8B2; 
            color: #344966; 
            border-left: 5px solid #BAFFDF; 
        }

        /* --- CONTENEDOR PRINCIPAL --- */
        .main-wrapper {
            flex: 1;
            display: flex;
            flex-direction: column;
            width: calc(100% - 280px);
        }

        /* BARRA SUPERIOR */
        .topbar {
            height: 80px;
            background-color: #ffffff;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 40px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.05);
        }

        .badge-rol {
            background-color: #BAFFDF;
            color: #344966;
            padding: 4px 12px;
            border-radius: 15px;
            font-size: 0.85rem;
            font-weight: bold;
        }

        .btn-regresar {
            background-color: #949396;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 5px;
            font-weight: bold;
            cursor: pointer;
            transition: 0.3s;
        }

        .btn-regresar:hover {
            background-color: #344966;
            color: #BAFFDF;
        }

        /* ÁREA DE CONTENIDO (EL PIZARRÓN) */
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
            border-top: 5px solid #344966;
        }
    </style>
</head>
<body>

    <aside class="sidebar">
        <header class="sidebar-header">
            <h2>📋 CONSULTAS</h2>
        </header>
        <nav>
            <ul>
                <li><a href="?opc=listarProfesores">👥 Profesores del Centro</a></li>
                <li><a href="?opc=listarAlumnos">👨‍🎓 Listar Alumnos</a></li>
                <li><a href="?opc=listarFaltas">📉 Faltas de Asistencia</a></li>
            </ul>
        </nav>
    </aside>

    <div class="main-wrapper">
        <header class="topbar">
            <div>
                <h3 style="color: #344966;">Panel de Información</h3>
                <span class="badge-rol"><?php echo $rol_usuario; ?></span>
            </div>
            <button class="btn-regresar" onclick="window.location.href='../profesor.php'">
                ⬅️ Regresar al Inicio
            </button>
        </header>

        <main class="content-area">
            <div class="php-container">
                <?php
                if(isset($_GET['opc'])){
                    switch($_GET['opc']){
                        case 'listarProfesores':
                            // Aquí se inyecta el código de las tarjetitas de profes que hicimos
                            include("listarProfesores.php");
                            break;

                        case 'listarAlumnos':
                            // Aquí se inyecta la lista de alumnos matriculados
                            include("listarAlumnos.php");
                            break;

                        case 'listarFaltas':
                            // Aquí se inyecta el reporte de inasistencias con semáforo de colores
                            include("listarFaltas.php");
                            break;
                        
                        default:
                            echo "<h3>Opción no disponible.</h3>";
                            break;
                    }   
                } else {
                    // Mensaje de bienvenida si no han seleccionado nada
                    echo "<div style='text-align: center; padding-top: 50px;'>";
                    echo "<h1 style='font-size: 3rem;'>📂</h1>";
                    echo "<h2 style='color: #344966;'>Bienvenido al Módulo de Listas</h2>";
                    echo "<p style='color: #949396; margin-top: 15px;'>Selecciona una categoría en el menú de la izquierda para visualizar la información detallada.</p>";
                    echo "</div>";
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