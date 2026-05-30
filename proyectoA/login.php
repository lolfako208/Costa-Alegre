<?php
    session_start();//Se inicia sesion con variable SESSION

    $mensajeError = "";//Variable para mensaje de error

    if(isset($_POST['iniciarSesion'])){//Si se selecciono el boton "Iniciar sesion"...
        $correo = $_POST['correo'];//Se guarda el correo ingresado en el formulario
        $contraseña = $_POST['contraseña'];//Se guarda la contrasena ingresada en el formulario

        require_once("paginas/conexiones/sentencias.php");//Se mandan a llamar las sentencias
        $obj = new objeto();//Se instancia un objeto para las sentencias
        
        $usuarioExiste = $obj->obtenerRolDeInicio($correo, $contraseña);//Se consulta el rol de las credenciales ingresadas 

        if($usuarioExiste && $usuarioExiste -> num_rows == 0){//Si la variable usuarioExiste no tiene filas...
            $mensajeError = "Las credenciales ingresadas son incorrectas.";//Las credenciales son incorrectas o no existe el usuario
        }else{//Sino...
            if($usuario = $usuarioExiste -> fetch_assoc()){//Se itera sobre las filas (una) de la variable usuarioExiste
                $_SESSION['idUsuario'] = $usuario['id'];//Se guarda el id obtenido con la sentencia
                $_SESSION['nombre'] = $usuario['nombre'];//Se guarda el nombre
                $_SESSION['rol'] = $usuario['rol'];//Se guarda el rol...
    
                //Para posteriormente redirigir al usuario a su pantalla de inicio correspondiente.
                if($_SESSION['rol'] == 'administrador'){
                    header("Location: paginas/administrador.php");//Con header("Location: ...") se cambia la pantalla actual por la que se ingresa
                }else if($_SESSION['rol'] == 'profesor'){
                    header("Location: paginas/profesor.php");
                }else if($_SESSION['rol'] == 'alumno'){
                    header("Location: paginas/alumno.php");
                }
                
                exit();//Por ultimo, se cierra la pagina actual (login), para abrir la pantalla de inicio del rol
            }
        }
    }
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="mainestilos.css">
    <title>Login - Sistema Escolar</title>

    <style>
        body.loginbody {
            margin: 0;
            padding: 0;
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            background-color: #344966;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .tarjeta-login {
            background-color: #ffffff;
            width: 100%;
            max-width: 400px;
            padding: 40px 30px;
            border-radius: 15px;
            box-shadow: 0 15px 30px rgba(0,0,0,0.3);
            text-align: center;
            border-top: 8px solid #BAFFDF;
        }

        .tarjeta-login h2 {
            color: #344966;
            margin-bottom: 30px;
            font-size: 1.8rem;
            letter-spacing: 1px;
        }

        .input-login {
            width: 100%;
            padding: 15px;
            margin-bottom: 20px;
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            font-size: 1rem;
            box-sizing: border-box;
            outline: none;
            transition: 0.3s;
        }

        .input-login:focus {
            border-color: #344966;
            background-color: #f4f4f5;
        }

        .btn-ingresar {
            width: 100%;
            background-color: #344966;
            color: #BAFFDF;
            border: none;
            padding: 15px;
            border-radius: 8px;
            font-size: 1.1rem;
            font-weight: bold;
            cursor: pointer;
            transition: 0.3s;
            text-transform: uppercase;
        }

        .btn-ingresar:hover {
            background-color: #27374D;
            transform: translateY(-2px);
        }

        .mensaje-error {
            background-color: #ffe6e6;
            color: #d63031;
            padding: 10px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-weight: bold;
            font-size: 0.9rem;
            border: 1px solid #d63031;
        }
    </style>
</head>
<body class="loginbody">
    
    <section class="tarjeta-login">
        <form action="" method="post" class="login">
            <h2>🏫 Bienvenido</h2>
            
            <?php 
            if($mensajeError != ""){
                echo "<div class='mensaje-error'>⚠️ " . $mensajeError . "</div>";
            }
            ?>

            <input type="email" name="correo" class="input-login" placeholder="Correo electrónico..." required>
            <input type="password" name="contraseña" class="input-login" placeholder="Contraseña..." required>
            
            <input type="submit" name="iniciarSesion" value="Iniciar Sesión" class="btn-ingresar">
        </form>
    </section>

</body>
</html>