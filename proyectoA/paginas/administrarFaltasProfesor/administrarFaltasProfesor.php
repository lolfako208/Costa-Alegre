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
    <title>Administrar Faltas - Maestro</title>
    
    <style>
        /* Pasamos una escoba para quitar los márgenes invisibles que pone el navegador por defecto */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        /* "body" es nuestra pared gigante. La pintamos del gris clarito de la escuela */
        body {
            display: flex;
            height: 100vh;
            background-color: #C3C3C3; 
            color: #344966; /* Letras de color azul marino intenso */
            overflow: hidden;
        }

        /* --- EL MENÚ SECRETO DE LA IZQUIERDA (LA BARRA AZUL) --- */
        .sidebar {
            width: 280px;
            background-color: #344966; 
            color: white;
            display: flex;
            flex-direction: column;
            box-shadow: 4px 0 15px rgba(0,0,0,0.1); /* Una sombrita negra para que resalte */
            z-index: 10;
        }

        /* La gorrita de nuestro menú donde ponemos el título principal */
        .sidebar-header {
            padding: 25px 20px;
            text-align: center;
            background-color: #27374D; /* Azul un poco más oscuro */
            border-bottom: 3px solid #BAFFDF; /* ¡Nuestra franja color menta! */
        }

        .sidebar-header h2 {
            font-size: 1.2rem;
            letter-spacing: 1px;
            color: #ffffff;
        }

        /* El estante donde acomodamos los botones del menú */
        .sidebar nav {
            flex: 1;
            padding-top: 20px;
            overflow-y: auto;
        }

        /* Le borramos los puntitos de lista a nuestras opciones de navegación */
        .sidebar ul { list-style: none; }
        .sidebar ul li { width: 100%; }

        /* ¡Así decoramos cada botón antes de tocarlo! */
        .sidebar ul li a {
            display: block;
            padding: 15px 25px;
            color: #ffffff;
            text-decoration: none; /* Le borramos la línea de subrayado al texto */
            font-size: 1.05rem;
            border-left: 5px solid transparent;
            transition: all 0.3s ease; /* Efecto como de plastilina, suavecito al cambiar de color */
        }

        /* ¿Qué pasa si pasas el mouse por encima? ¡Brilla en gris clarito y color menta! ✨ */
        .sidebar ul li a:hover {
            background-color: #ABA8B2; 
            color: #344966; 
            border-left: 5px solid #BAFFDF; 
        }

        /* --- LA PANTALLA GIGANTE DE LA DERECHA (LA ZONA DE PASE DE LISTA) --- */
        .main-wrapper {
            flex: 1;
            display: flex;
            flex-direction: column;
            width: calc(100% - 280px);
        }

        /* --- LA BARRA BLANCA DEL TECHO --- */
        .topbar {
            height: 80px;
            background-color: #ffffff;
            display: flex;
            align-items: center;
            justify-content: space-between; /* Manda el título a la izquierda y el botón a la derecha */
            padding: 0 40px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.05);
            z-index: 5;
        }

        .header-info h3 {
            color: #344966;
            font-size: 1.3rem;
        }

        /* ¡La etiquetita bonita con tu puesto de Maestro! */
        .badge-rol {
            background-color: #BAFFDF; /* Color Menta */
            color: #344966;
            padding: 3px 10px;
            border-radius: 15px; /* Súper redondita */
            font-size: 0.8rem;
            font-weight: bold;
            text-transform: uppercase;
        }

        /* --- NUESTRO BOTÓN PARA REGRESAR A LA PÁGINA ANTERIOR --- */
        .btn-regresar {
            background-color: #949396; /* Gris de tus colores mágicos */
            color: #ffffff;
            border: none;
            padding: 10px 20px;
            border-radius: 5px;
            font-size: 1rem;
            font-weight: bold;
            cursor: pointer; /* Hace que el cursor cambie a una manita 👆 */
            transition: all 0.3s ease;
        }

        /* Si lo tocas con el mouse, se vuelve azul marino */
        .btn-regresar:hover {
            background-color: #344966; 
            color: #BAFFDF; 
            box-shadow: 0 4px 10px rgba(0,0,0,0.15);
        }

        /* --- EL ÁREA BLANCA DONDE HACEMOS EL TRABAJO DURO --- */
        .content-area {
            flex: 1;
            padding: 40px;
            overflow-y: auto;
        }

        /* La hoja de máquina gigante donde van a aparecer los formularios */
        .php-container {
            background-color: #ffffff;
            padding: 35px;
            border-radius: 10px;
            box-shadow: 0 6px 20px rgba(0,0,0,0.08);
            min-height: 500px;
            border-top: 5px solid #344966; /* Le ponemos una pestaña superior elegante */
        }
    </style>
</head>
<body>

    <aside class="sidebar">
        <header class="sidebar-header">
            <h2>🚫 ASISTENCIA</h2>
        </header>
        <nav>
            <ul>
                <li><a href="?opc=ponerFaltas">📝 Pasar Lista (Poner Faltas)</a></li>
                <li><a href="?opc=modificarFaltas">✏️ Modificar Faltas</a></li>
            </ul>
        </nav>
    </aside>

    <div class="main-wrapper">
        
        <header class="topbar">
            <div class="header-info">
                <h3>Control de Inasistencias</h3>
                <span class="badge-rol">Rol: <?php echo htmlspecialchars($rol_usuario); ?></span>
            </div>
            
            <button class="btn-regresar" onclick="window.location.href='../profesor.php'">
                ⬅️ Regresar
            </button>
        </header>

        <main class="content-area">
            
            <div class="php-container">
                <?php
                // ¡EL CEREBRO DE NUESTRA PÁGINA DESPIERTA (PHP)! 🧠🤖
                
                // El cerebro pregunta: "¿El maestro ya le dio clic a algún botón del menú izquierdo?"
                if(isset($_GET['opc'])){
                    
                    // "Switch" es como el operador de las vías del tren. 
                    // Lee el letrero del botón que tocaste y te cambia de carril.
                    switch($_GET['opc']){
                        
                        // Si el profe pidió pasar lista...
                        case 'ponerFaltas':
                            include("ponerFaltas.php"); // ¡Trae los papeles para poner faltas!
                            break; // Le ponemos el freno de mano al tren para que se detenga ahí.

                        // Si el profe quiere borrarle la falta a alguien que llegó tarde...
                        case 'modificarFaltas':
                            include("modificarFaltas.php"); // ¡Trae el borrador y la lista antigua!
                            break; // Volvemos a frenar el tren.
                            
                        // Por si acaso la compu se confunde con una opción rara:
                        default:
                            echo "<h3 style='color:#e74c3c;'>Opción no válida.</h3>";
                            break;
                    }
                } else {
                    // Si el maestro acaba de abrir la página y todavía no elige nada, lo saludamos:
                    echo "<h3 style='color: #344966;'>¡Bienvenido a tu registro de asistencia! ⏰</h3>
                          <hr style='border: 1px solid #ABA8B2; margin: 15px 0;'>
                          <p style='color: #949396;'>👈 Elige una opción en el menú azul de la izquierda para registrar a los alumnos ausentes o para justificar faltas pasadas.</p>";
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