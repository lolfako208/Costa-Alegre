<?php 
session_start();

if(!isset($_SESSION['idUsuario'])){
    header("Location: .../index.html");
    exit();
}

header("Cache-Control: no-cache, no-store, must-revalidate");
header("Pragma: no-cache");
header("Expires: 0");

$rol_usuario = isset($_SESSION['rol']) ? $_SESSION['rol'] : 'Alumno';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Administrar Justificantes - Alumno</title>
    
    <style>
        /* Limpiamos nuestra mesa de trabajo (quitamos márgenes por defecto) */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        /* La pantalla gigante la pintamos de gris para que no lastime los ojitos */
        body {
            display: flex;
            height: 100vh;
            background-color: #C3C3C3; 
            color: #344966; /* Pintamos las letras de azul marino */
            overflow: hidden;
        }

        /* --- EL MENÚ ESCONDIDO (LA BARRA AZUL A LA IZQUIERDA) --- */
        .sidebar {
            width: 280px;
            background-color: #344966; /* Azul marino */
            color: white;
            display: flex;
            flex-direction: column;
            box-shadow: 4px 0 15px rgba(0,0,0,0.1); /* Una sombrita para que resalte */
            z-index: 10;
        }

        /* El sombrerito del menú donde va el título principal */
        .sidebar-header {
            padding: 25px 20px;
            text-align: center;
            background-color: #27374D; 
            border-bottom: 3px solid #BAFFDF; /* ¡Nuestra rayita especial color menta! */
        }

        .sidebar-header h2 {
            font-size: 1.3rem;
            letter-spacing: 1px;
            color: #ffffff;
        }

        /* Aquí es donde guardamos nuestros botones */
        .sidebar nav {
            flex: 1;
            padding-top: 20px;
            overflow-y: auto;
        }

        /* Quitamos los puntitos feos de nuestra lista de botones */
        .sidebar ul { list-style: none; }
        .sidebar ul li { width: 100%; }

        /* ¡Así se ven los botones antes de tocarlos! */
        .sidebar ul li a {
            display: block;
            padding: 15px 25px;
            color: #ffffff;
            text-decoration: none; /* Le borramos la rayita de abajo a las palabras */
            font-size: 1.05rem;
            border-left: 5px solid transparent;
            transition: all 0.3s ease; /* Para que pinte suavecito */
        }

        /* ¿Qué pasa si pasas el ratón por encima? ¡Magia! Cambia a gris y menta */
        .sidebar ul li a:hover {
            background-color: #ABA8B2; 
            color: #344966; 
            border-left: 5px solid #BAFFDF; 
        }

        /* --- LA PARTE GIGANTE DE LA DERECHA --- */
        .main-wrapper {
            flex: 1;
            display: flex;
            flex-direction: column;
            width: calc(100% - 280px);
        }

        /* --- EL TECHO BLANCO DE HASTA ARRIBA --- */
        .topbar {
            height: 80px;
            background-color: #ffffff;
            display: flex;
            align-items: center;
            justify-content: space-between; /* Empuja las cosas hacia las orillas */
            padding: 0 40px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.05);
            z-index: 5;
        }

        .header-info h3 {
            color: #344966;
            font-size: 1.3rem;
        }

        /* ¡Tu etiqueta brillosa que dice quién eres! */
        .badge-rol {
            background-color: #BAFFDF; /* Menta */
            color: #344966;
            padding: 3px 10px;
            border-radius: 15px; /* Súper redondita */
            font-size: 0.8rem;
            font-weight: bold;
            text-transform: uppercase;
        }

        /* --- NUESTRO BOTÓN PARA ESCAPAR (REGRESAR) --- */
        .btn-regresar {
            background-color: #949396; 
            color: #ffffff;
            border: none;
            padding: 10px 20px;
            border-radius: 5px;
            font-size: 1rem;
            font-weight: bold;
            cursor: pointer; /* Tu flechita del ratón se hace una manita 👆 */
            transition: all 0.3s ease;
        }

        /* Cuando lo tocas, se pone azul marino */
        .btn-regresar:hover {
            background-color: #344966; 
            color: #BAFFDF; 
            box-shadow: 0 4px 10px rgba(0,0,0,0.15);
        }

        /* --- NUESTRA ÁREA DE TRABAJO --- */
        .content-area {
            flex: 1;
            padding: 40px;
            overflow-y: auto;
        }

        /* La hoja de papel blanca gigante donde aparecen los formularios */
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
            <h2>MIS JUSTIFICANTES</h2>
        </header>
        <nav>
            <ul>
                <li><a href="?opc=solicitarJustificante">📝 Pedir un justificante</a></li>
                <li><a href="?opc=verificarEstadoJustificantes">👀 Ver mis justificantes</a></li>
            </ul>
        </nav>
    </aside>

    <div class="main-wrapper">
        
        <header class="topbar">
            <div class="header-info">
                <h3>Permisos e Inasistencias</h3>
                <span class="badge-rol">Rol: <?php echo htmlspecialchars($rol_usuario); ?></span>
            </div>
            
            <button class="btn-regresar" onclick="window.location.href='../alumno.php'">
                ⬅️ Regresar
            </button>
        </header>

        <main class="content-area">
            
            <div class="php-container">
                <?php
                // ¡EL CEREBRO DE LA PÁGINA EMPIEZA A PENSAR (PHP)! 🧠🤖
                
                // Primero pregunta: "¿Hiciste clic en algún botón del menú?"
                if (isset($_GET['opc'])) {
                    
                    // Switch es el maquinista del tren. Te lleva a la estación que pediste.
                    switch ($_GET['opc']) {
                        
                        // Si quieres pedir un permiso, llama a este archivo:
                        case 'solicitarJustificante':
                            include("solicitarJustificante.php");
                            break; // ¡Frena el tren!

                        // Si quieres ver si ya te aceptaron el permiso, llama a este otro:
                        case 'verificarEstadoJustificantes':
                            include("verificarEstadoJustificantes.php");
                            break; // ¡Frena el tren!
                            
                        // Si tratas de ir a un lugar que no existe:
                        default:
                            echo "<h3 style='color:#e74c3c;'>Uy, esta opción no existe.</h3>";
                            break;
                    }
                } else {
                    // Si acabas de entrar y todavía no tocas nada, la compu te da la bienvenida:
                    echo "<h3 style='color: #344966;'>¡Bienvenido a tu panel de justificantes! 🏥</h3>
                          <hr style='border: 1px solid #ABA8B2; margin: 15px 0;'>
                          <p style='color: #949396;'>👈 Elige una opción en el menú azul para enviar una receta médica o ver si tus maestros ya justificaron tu falta.</p>";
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