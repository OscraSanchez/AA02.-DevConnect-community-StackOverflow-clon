<?php
// Página de registro. Si ya hay sesión iniciada, vamos directamente a las preguntas.
session_start();
include_once('../includes/funciones.php');

if (isset($_SESSION['id_usuario'])) {
    header('Location: ../preguntas/preguntas.php');
    exit();
}

// si el registro ha fallado, validar_registro.php nos devuelve los datos por la url
// para que el usuario no tenga que volver a escribirlo todo
$username = "";
$nombre = "";
$email = "";

if (isset($_GET['username'])) {
    $username = $_GET['username'];
}
if (isset($_GET['nombre'])) {
    $nombre = $_GET['nombre'];
}
if (isset($_GET['email'])) {
    $email = $_GET['email'];
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DevConnect - Registro</title>
    <link rel="stylesheet" href="../css/estilo.css">
</head>
<body class="portada">

<div class="tarjeta-auth">
    <div class="lado-azul">
        <h1>&lt;/&gt; DevConnect</h1>
        <p>Crea tu cuenta y únete a la comunidad.</p>
        <ul>
            <li>Es gratis</li>
            <li>Solo necesitas un email</li>
            <li>Tu contraseña se guarda encriptada</li>
        </ul>
    </div>

    <div class="lado-form">
        <h2>Crear cuenta</h2>

        <?php
        // los errores llegan por la url desde validar_registro.php
        if (isset($_GET['usernameVacio'])) {
            echo "<p class='error'>Username vacío.</p>";
        }
        if (isset($_GET['usernameMal'])) {
            echo "<p class='error'>El username solo puede tener letras y números (máximo 30).</p>";
        }
        if (isset($_GET['usernameRepetido'])) {
            echo "<p class='error'>Ese username ya existe.</p>";
        }
        if (isset($_GET['nombreVacio'])) {
            echo "<p class='error'>Has de escribir tu nombre real.</p>";
        }
        if (isset($_GET['nombreMal'])) {
            echo "<p class='error'>El nombre real es demasiado largo (máximo 60).</p>";
        }
        if (isset($_GET['emailVacio'])) {
            echo "<p class='error'>Email vacío.</p>";
        }
        if (isset($_GET['emailMal'])) {
            echo "<p class='error'>El formato del email es incorrecto.</p>";
        }
        if (isset($_GET['emailRepetido'])) {
            echo "<p class='error'>Ese email ya está registrado.</p>";
        }
        if (isset($_GET['passwordVacio'])) {
            echo "<p class='error'>Contraseña vacía.</p>";
        }
        if (isset($_GET['passwordMal'])) {
            echo "<p class='error'>La contraseña debe tener al menos 8 caracteres, con letras y números.</p>";
        }
        if (isset($_GET['passwordDistinta'])) {
            echo "<p class='error'>Las dos contraseñas no coinciden.</p>";
        }
        ?>

        <!-- Validación en el cliente SIN JavaScript: con los atributos required, maxlength, pattern y type=email -->
        <form action="./validar_registro.php" method="post">
            <label for="username">Nombre de usuario</label>
            <input type="text" id="username" name="username" maxlength="30" pattern="[a-zA-Z0-9]+" title="Solo letras y números" required value="<?php echo Limpiar($username); ?>">

            <label for="nombre">Nombre real</label>
            <input type="text" id="nombre" name="nombre" maxlength="60" required value="<?php echo Limpiar($nombre); ?>">

            <label for="email">Email</label>
            <input type="email" id="email" name="email" maxlength="80" required value="<?php echo Limpiar($email); ?>">

            <!-- el pattern obliga a que haya al menos una letra y un número -->
            <label for="password">Contraseña (mínimo 8, con letras y números)</label>
            <input type="password" id="password" name="password" minlength="8" pattern="(?=.*[A-Za-z])(?=.*[0-9]).{8,}" title="Mínimo 8 caracteres con letras y números" required>

            <!-- Se pide la contraseña dos veces: el servidor comprueba que son iguales -->
            <label for="password2">Repite la contraseña</label>
            <input type="password" id="password2" name="password2" required>

            <input type="submit" value="Registrarme" name="registrar" class="grande">
        </form>

        <p class="cambio">¿Ya tienes cuenta? <a href="./login.php">Inicia sesión</a></p>
    </div>
</div>

</body>
</html>
