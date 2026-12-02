<?php
// Página de inicio de sesión. Si ya hay sesión iniciada, vamos directamente a las preguntas.
session_start();
include_once('../includes/funciones.php');

if (isset($_SESSION['id_usuario'])) {
    header('Location: ../preguntas/preguntas.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DevConnect - Iniciar sesión</title>
    <link rel="stylesheet" href="../css/estilo.css">
</head>
<body class="portada">

<!-- ventana del login: a la izquierda el texto de bienvenida y a la derecha el formulario -->
<div class="tarjeta-auth">
    <div class="lado-azul">
        <h1>&lt;/&gt; DevConnect</h1>
        <p>La comunidad donde los desarrolladores preguntan, responden y se hacen amigos.</p>
        <ul>
            <li>Pregunta lo que no sepas</li>
            <li>Ayuda a otros y recibe likes</li>
            <li>Chatea con tus amigos</li>
        </ul>
    </div>

    <div class="lado-form">
        <h2>Iniciar sesión</h2>

        <?php
        // mensajes que llegan por la url (desde validar_registro.php o validar_login.php)
        if (isset($_GET['registrado'])) {
            echo "<p class='ok'>Registro completado. Ya puedes iniciar sesión.</p>";
        }
        if (isset($_GET['loginMal'])) {
            echo "<p class='error'>Usuario o contraseña incorrectos.</p>";
        }
        ?>

        <!-- el formulario se envía a validar_login.php, que comprueba el usuario y la contraseña -->
        <form action="./validar_login.php" method="post">
            <!-- required hace que el navegador no deje enviar el formulario vacío -->
            <label for="username">Nombre de usuario</label>
            <input type="text" id="username" name="username" maxlength="30" required>

            <label for="password">Contraseña</label>
            <input type="password" id="password" name="password" required>

            <!-- el name="entrar" lo usa validar_login.php para saber que venimos del formulario -->
            <input type="submit" value="Entrar" name="entrar" class="grande">
        </form>

        <p class="cambio">¿No tienes cuenta? <a href="./registro.php">Regístrate</a></p>
    </div>
</div>

</body>
</html>
