<?php 
session_start(); 

if(!isset($_SESSION['idUsuario'])){
    header("Location: ../index.html");
    exit();
}

header("Cache-Control: no-cache, no-store, must-revalidate");
header("Pragma: no-cache");
header("Expires: 0");

// Si tu login guarda el rol en una variable de sesión, la usaremos. 
// Si no existe (por ejemplo, si estás probando directo), pondrá "Administrador" por defecto.
$rol_usuario = isset($_SESSION['rol']) ? $_SESSION['rol'] : 'Administrador';

?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inicio - <?php echo $rol_usuario; ?></title>
    <style>
        /* Restablecimiento general */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        /* Fondo general usando el gris claro de tu paleta */
        body {
            background-color: #C3C3C3;
            color: #344966; 
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        /* --- ENCABEZADO SUPERIOR --- */
        header {
            background-color: #344966; /* Azul marino */
            color: #ffffff; 
            padding: 20px 40px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
        }

        /* Contenedor para el título y el rol */
        .header-info {
            display: flex;
            flex-direction: column;
            gap: 8px; /* Espacio entre el título y la etiqueta del rol */
        }

        .header-info h2 {
            font-size: 1.5rem;
            letter-spacing: 1px;
            color: #ffffff;
        }

        /* Etiqueta del ROL */
        .badge-rol {
            background-color: #BAFFDF; /* Color menta */
            color: #344966; /* Texto azul marino para contrastar */
            padding: 4px 12px;
            border-radius: 20px; /* Bordes muy redondeados tipo píldora */
            font-size: 0.85rem;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 1px;
            align-self: flex-start; /* Para que la etiqueta no se estire */
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }

        /* --- BOTÓN DE CERRAR SESIÓN --- */
        .btn-logout {
            background-color: #949396; /* Gris medio */
            color: #ffffff;
            border: none;
            padding: 10px 20px;
            border-radius: 5px;
            font-size: 1rem;
            font-weight: bold;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .btn-logout:hover {
            background-color: #ABA8B2; /* Gris más claro */
            color: #344966;
            box-shadow: 0 2px 8px rgba(0,0,0,0.2);
        }

        /* --- CONTENEDOR PRINCIPAL (Tarjetas) --- */
        main {
            flex: 1;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 40px;
        }

        ul {
            list-style: none;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 30px;
            width: 100%;
            max-width: 1000px;
        }

        /* --- ESTILO DE LAS TARJETAS --- */
        li a {
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            background-color: #ffffff;
            color: #344966;
            text-decoration: none;
            padding: 50px 20px;
            border-radius: 10px;
            font-size: 1.3rem;
            font-weight: bold;
            text-align: center;
            box-shadow: 0 6px 15px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
            border-bottom: 6px solid #ABA8B2; 
        }

        li a:hover {
            transform: translateY(-8px); 
            background-color: #BAFFDF; 
            color: #344966;
            border-bottom-color: #344966; 
            box-shadow: 0 12px 25px rgba(0, 0, 0, 0.2);
        }

        .icon {
            font-size: 2.5rem;
            margin-bottom: 15px;
        }
    </style>
</head>
<body>

    <header>
        <div class="header-info">
            <h2>BIENVENIDO AL SISTEMA</h2>
            <span class="badge-rol">Ingresaste como: <?php echo htmlspecialchars($rol_usuario); ?></span>
        </div>

        <form action="../logout.php" method="post">
            <button type="submit" class="btn-logout">Cerrar Sesión</button>
        </form>
    </header>

    <main>
        <ul>
            <li>
                <a href="administrarusuarios/administrarusuarios.php">
                    <span class="icon">👥</span>
                    Administrar Usuarios
                </a>
            </li>
            <li>
                <a href="administrarAsignaturas/administrarAsignaturas.php">
                    <span class="icon">📚</span>
                    Administrar Asignaturas
                </a>
            </li>
            <li>
                <a href="administrarJustificantes/justificantes.php">
                    <span class="icon">📝</span>
                    Administrar Justificantes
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