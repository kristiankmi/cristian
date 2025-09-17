<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>login y registro - Motos MYV</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,100..900;1,100..900&display=swap"
        rel="stylesheet">

    <link rel="stylesheet" href="css/estilo2.css">

    <head>

    <body>

        <main>
            <div class="contenedor__todo">
                <div class="caja__trasera">
                    <div class="caja__trasera-login">
                        <h3>¿Ya tienes una cuenta?</h3>
                        <p>Inicia sesión para entrar en la pagina</p>
                        <button id="btn__iniciar-sesion">Iniciar Sesión</button>

                    </div>
                    <div class="caja__trasera-register">
                        <h3>¿Aun no tienes una cuenta?</h3>
                        <p>Registrate para que puedas iniciar sesion</p>
                        <button id="btn__registrarse">Registrarse</button>

                    </div>
                </div>
                <!--Formulario de Login y Registro-->
                <div class="contenedor__login-register">
                    <!--login-->
                    <form action="" class="formulario__login">
                        <h2>Iniciar sesion</h2>
                        <input type="text" placeholder="Correo Electronico">
                        <input type="password" placeholder="Contraseña">
                        <button>Entrar</button>


                    </form>
                    <!--registro-->

                    <form action="php/registgro:usuario_be.php" metod="POST" class="formulario__register">
                        <h2>Registrarse</h2>
                        <input type="text" placeholder="Nombre Completo" name="nombre_completo">
                        <input type="text" placeholder="Correo Electronico" name="correo">
                        <input type="text" placeholder="Usuario" namw="usuario">
                        <input type="password" placeholder="Contraseña" name="contrasena">
                        <button>Registrate</button>
                    </form>
                </div>
            </div>
        </main>
        <script src="js/script.js"></script>
    </body>

</html>