<?php 
// ¡Iniciamos la sesión! Es como ponerle a nuestro usuario un gafete con su nombre.
session_start();

if(!isset($_SESSION['idUsuario'])){
    header("Location: ../index.html");
    exit();
}

header("Cache-Control: no-cache, no-store, must-revalidate");
header("Pragma: no-cache");
header("Expires: 0");

// Aquí revisamos si el usuario tiene su gafete de "Rol". Si no lo tiene, le ponemos "Administrador".
$rol_usuario = isset($_SESSION['rol']) ? $_SESSION['rol'] : 'Administrador';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Administrar Usuarios</title>
    
    <style>
        /* Le quitamos los márgenes feos que pone el navegador por defecto */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        /* El "body" es toda la pantalla. La pintamos de gris clarito para no lastimar los ojos */
        body {
            display: flex;
            height: 100vh;
            background-color: #C3C3C3; 
            color: #344966; 
            overflow: hidden;
        }

        /* --- LA BARRA LATERAL (MENÚ) --- */
        /* Es la cajita azul oscuro que va a estar a la izquierda de la pantalla */
        .sidebar {
            width: 280px;
            background-color: #344966; 
            color: white;
            display: flex;
            flex-direction: column;
            box-shadow: 4px 0 15px rgba(0,0,0,0.1);
            z-index: 10;
        }

        /* El cuadrito de hasta arriba en el menú donde va el título */
        .sidebar-header {
            padding: 25px 20px;
            text-align: center;
            background-color: #27374D; 
            border-bottom: 3px solid #BAFFDF; /* ¡Una rayita color menta para que se vea genial! */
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

        /* Le quitamos los puntitos feos a la lista */
        .sidebar ul { list-style: none; }
        .sidebar ul li { width: 100%; }

        /* ¡Así se ven los botones del menú! */
        .sidebar ul li a {
            display: block;
            padding: 15px 25px;
            color: #ffffff;
            text-decoration: none; /* Le quitamos la rayita de abajo a las letras */
            font-size: 1.05rem;
            border-left: 5px solid transparent;
            transition: all 0.3s ease; /* Hace que el cambio de color sea suavecito */
        }

        /* ¿Qué pasa cuando pasas el ratoncito (mouse) por encima del botón? ¡Cambia de color! */
        .sidebar ul li a:hover {
            background-color: #ABA8B2; 
            color: #344966; 
            border-left: 5px solid #BAFFDF; 
        }

        /* --- LA PARTE DERECHA DE LA PANTALLA --- */
        .main-wrapper {
            flex: 1;
            display: flex;
            flex-direction: column;
            width: calc(100% - 280px);
        }

        /* --- LA BARRA DE ARRIBA (EL TECHO) --- */
        /* Es la cajita blanca que va en la parte de arriba de tu pantalla */
        .topbar {
            height: 80px;
            background-color: #ffffff;
            display: flex;
            align-items: center;
            justify-content: space-between; /* Pone las cosas separadas (una a la izq y otra a la der) */
            padding: 0 40px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.05);
            z-index: 5;
        }

        .header-info h3 {
            color: #344966;
            font-size: 1.3rem;
        }

        /* Es la etiquetita que dice si eres Administrador o Alumno */
        .badge-rol {
            background-color: #BAFFDF;
            color: #344966;
            padding: 3px 10px;
            border-radius: 15px; /* Bordes redonditos como una pastilla */
            font-size: 0.8rem;
            font-weight: bold;
            text-transform: uppercase;
        }

        /* --- EL BOTÓN DE REGRESAR --- */
        .btn-regresar {
            background-color: #949396; 
            color: #ffffff;
            border: none;
            padding: 10px 20px;
            border-radius: 5px;
            font-size: 1rem;
            font-weight: bold;
            cursor: pointer; /* Hace que el ratoncito se vuelva una manita */
            transition: all 0.3s ease;
        }

        /* Cuando el ratoncito pasa por el botón de regresar, se vuelve azul marino */
        .btn-regresar:hover {
            background-color: #344966; 
            color: #BAFFDF; 
            box-shadow: 0 4px 10px rgba(0,0,0,0.15);
        }

        /* --- LA CAJA BLANCA DONDE TRABAJAMOS --- */
        /* Aquí es donde van a aparecer los formularios para llenar */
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
            <h2>MÓDULO USUARIOS</h2>
        </header>
        <nav>
            <ul>
                <li><a href="?opc=altausuario">👤 Alta de usuario</a></li>
                <li><a href="?opc=modificarusuario">✏️ Modificar usuario</a></li>
                <li><a href="?opc=matricularAlumno">🎒 Matricular alumno</a></li>
                <li><a href="?opc=bajausuario">❌ Baja de usuario</a></li>
            </ul>
        </nav>
    </aside>

    <div class="main-wrapper">
        
        <header class="topbar">
            <div class="header-info">
                <h3>Gestión de Usuarios</h3>
                <span class="badge-rol">Rol: <?php echo htmlspecialchars($rol_usuario); ?></span>
            </div>
            
            <button class="btn-regresar" onclick="window.location.href='../administrador.php'">
                ⬅️ Regresar
            </button>
        </header>

        <main class="content-area">
            
            <div class="php-container">
                <?php
                
                // Primero, el cerebro se pregunta: "¿El usuario tocó algún botón del menú?"
                if (isset($_GET['opc'])) {
                    
                    // "Switch" es como una serie de puertas mágicas. 
                    // El cerebro mira qué palabra (opc) le mandaste y abre esa puerta.
                    switch ($_GET['opc']) {
                        
                        // Si le mandaste la palabra 'altausuario', abre esta puerta:
                        case 'altausuario':
                            include("formularioaltausuario.php"); // Llama al archivo para crear usuarios
                            break; // Cierra la puerta para no abrir las demás.

                        // Si le mandaste la palabra 'bajausuario', abre esta puerta:
                        case 'bajausuario':
                            include("bajausuario.php"); // Llama al archivo para borrar usuarios
                            break;  

                        // Si le mandaste la palabra 'modificarusuario', abre esta:
                        case 'modificarusuario':
                            include("modificarusuario.php"); // Llama al archivo para editar
                            break;  

                        // Si le mandaste la palabra 'matricularAlumno', abre esta otra:
                        case 'matricularAlumno':
                            include("matricularAlumno.php"); // Llama al archivo para matricular
                            break;
                            
                        // Si pones una palabra inventada que no existe, te avisa que te equivocaste.
                        default:
                            echo "<h3 style='color:#e74c3c;'>Opción no válida.</h3>";
                            break;
                    }
                } else {
                    // Si apenas entraste y no has tocado ningún botón, te da un mensajito de bienvenida.
                    echo "<h3 style='color: #344966;'>Bienvenido al panel de Usuarios</h3>
                          <hr style='border: 1px solid #ABA8B2; margin: 15px 0;'>
                          <p style='color: #949396;'>👈 Haz clic en una opción del menú azul a tu izquierda para empezar a trabajar con los usuarios.</p>";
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