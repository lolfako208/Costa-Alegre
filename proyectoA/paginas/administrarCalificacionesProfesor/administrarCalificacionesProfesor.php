<?php 
// Iniciar sesión
session_start();

// Validar que el usuario está autentificado
if(!isset($_SESSION['idUsuario'])){
    header("Location: ../index.html");
    exit();
}

// Evitar caché de la página
header("Cache-Control: no-cache, no-store, must-revalidate");
header("Pragma: no-cache");
header("Expires: 0");

// Obtener el rol del usuario, o usar Profesor por defecto
$rol_usuario = isset($_SESSION['rol']) ? $_SESSION['rol'] : 'Profesor';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Administrar Calificaciones - Maestro</title>
    
    <style>
        /* Reset básico */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        /* Diseño principal de la página */
        body {
            display: flex;
            height: 100vh;
            background-color: #C3C3C3; 
            color: #344966;
            overflow: hidden;
        }

        /* Barra lateral */
        .sidebar {
            width: 280px;
            background-color: #344966; 
            color: white;
            display: flex;
            flex-direction: column;
            box-shadow: 4px 0 15px rgba(0,0,0,0.1);
            z-index: 10;
        }

        /* Encabezado del menú */
        .sidebar-header {
            padding: 25px 20px;
            text-align: center;
            background-color: #27374D; 
            border-bottom: 3px solid #BAFFDF;
        }

        .sidebar-header h2 {
            font-size: 1.2rem;
            letter-spacing: 1px;
            color: #ffffff;
        }

        /* La bolsita donde guardamos los botones del menú */
        .sidebar nav {
            flex: 1;
            padding-top: 20px;
            overflow-y: auto;
        }

        /* Le borramos los puntos negros a lista de opciones */
        .sidebar ul { list-style: none; }
        .sidebar ul li { width: 100%; }

        /* botones antes de tocar*/
        .sidebar ul li a {
            display: block;
            padding: 15px 25px;
            color: #ffffff;
            text-decoration: none; /* Le quitamos la rayita de abajo a las letras */
            font-size: 1.05rem;
            border-left: 5px solid transparent;
            transition: all 0.3s ease; /* Efecto al cambiar de color */
        }

        /* animacion hover*/
        .sidebar ul li a:hover {
            background-color: #ABA8B2; 
            color: #344966; 
            border-left: 5px solid #BAFFDF; 
        }

        /* --- LA CAJA DE LA DERECHA*/
        .main-wrapper {
            flex: 1;
            display: flex;
            flex-direction: column;
            width: calc(100% - 280px);
        }

        /* Barra superior */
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

        .header-info h3 {
            color: #344966;
            font-size: 1.3rem;
        }

        /*estampa para titulo de profesor*/
        .badge-rol {
            background-color: #BAFFDF; /* Menta */
            color: #344966;
            padding: 3px 10px;
            border-radius: 15px; 
            font-size: 0.8rem;
            font-weight: bold;
            text-transform: uppercase;
        }

        /* --- BOTÓN PARA ESCAPAR A LA PÁGINA PRINCIPAL --- */
        .btn-regresar {
            background-color: #949396; 
            color: #ffffff;
            border: none;
            padding: 10px 20px;
            border-radius: 5px;
            font-size: 1rem;
            font-weight: bold;
            cursor: pointer; /* Hace que el raton se transforme en una mano  */
            transition: all 0.3s ease;
        }

        /* Si lo tocas con la flechita, se pone de color azul marino */
        .btn-regresar:hover {
            background-color: #344966; 
            color: #BAFFDF; 
            box-shadow: 0 4px 10px rgba(0,0,0,0.15);
        }

        /* --- EL PIZARRÓN DONDE HACEMOS EL TRABAJO DURO --- */
        .content-area {
            flex: 1;
            padding: 40px;
            overflow-y: auto;
        }

        /* La gran hoja blanca donde van a aparecer los formularios mágicos */
        .php-container {
            background-color: #ffffff;
            padding: 35px;
            border-radius: 10px;
            box-shadow: 0 6px 20px rgba(0,0,0,0.08);
            min-height: 500px;
            border-top: 5px solid #344966; /* Le ponemos un marco en la parte de arriba */
        }
    </style>
</head>
<body>

    <aside class="sidebar">
        <header class="sidebar-header">
            <h2>💯 CALIFICACIONES</h2>
        </header>
        <nav>
            <ul>
                <li><a href="?opc=ponerCalificaciones">📝 Poner Calificaciones</a></li>
                <li><a href="?opc=modificarCalificaciones">✏️ Modificar Calificaciones</a></li>
            </ul>
        </nav>
    </aside>

    <div class="main-wrapper">
        
        <header class="topbar">
            <div class="header-info">
                <h3>Centro de Evaluaciones</h3>
                <span class="badge-rol">Rol: <?php echo htmlspecialchars($rol_usuario); ?></span>
            </div>
            
            <button class="btn-regresar" onclick="window.location.href='../profesor.php'">
                ⬅️ Regresar
            </button>
        </header>

        <main class="content-area">
            
            <div class="php-container">
                <?php
                // Cargar la página según la opción seleccionada
                if(isset($_GET['opc'])){
                    switch($_GET['opc']){
                        case 'ponerCalificaciones':
                            include("ponerCalificaciones.php");
                            break;

                        case 'modificarCalificaciones':
                            include("modificarCalificaciones.php");
                            break;
                            
                        default:
                            echo "<h3 style='color:#e74c3c;'>Opción no válida.</h3>";
                            break;
                    }
                } else {
                    // Mensaje inicial si no se seleccionó ninguna opción
                    echo "<h3 style='color: #344966;'>¡Bienvenido a tu registro de calificaciones! 🎓</h3>
                          <hr style='border: 1px solid #ABA8B2; margin: 15px 0;'>
                          <p style='color: #949396;'>👈 Elige una opción en el menú azul para empezar a calificar los trabajos de tus alumnos o para corregir algún error.</p>";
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