<?php
include_once('../includes/comprobar_sesion.php');

// Nombre del archivo actual (por ejemplo "amigos.php") para marcar en el menú la página en la que estamos
$paginaActual = basename($_SERVER['SCRIPT_NAME']);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DevConnect</title>
    <link rel="stylesheet" href="../css/estilo.css">
</head>
<body>

<?php
// sonido de inicio de windows: solo suena justo despues de iniciar sesion
// (se usa la etiqueta audio de HTML, sin JavaScript)
if (isset($_SESSION['sonido_inicio'])) {
    echo "<audio src='../video/Sonido_entrada_de_WindowsXP.mp3' autoplay></audio>";
    // lo borramos para que no vuelva a sonar en cada pagina
    unset($_SESSION['sonido_inicio']);
}
?>

<header>
    <div class="barra">
        <a class="logo" href="../preguntas/preguntas.php"><span class="logo-icono">&lt;/&gt;</span> Dev<strong>Connect</strong></a>
        <span class="usuario">
            <span class="avatar"><?php echo Inicial($_SESSION['nombre_real']); ?></span>
            <strong><?php echo Limpiar($_SESSION['nombre_real']); ?></strong>
        </span>
        <a class="salir" href="../auth/cerrar_sesion.php">Cerrar sesión</a>
    </div>
</header>

<div class="layout">

    <!-- MENÚ LATERAL -->
    <aside class="lateral">
        <nav>
            <a href="../preguntas/preguntas.php" <?php if ($paginaActual == 'preguntas.php' || $paginaActual == 'ver_pregunta.php') {echo "class='activo'"; } ?>>Preguntas</a>
            <a href="../preguntas/mis_preguntas.php" <?php if ($paginaActual == 'mis_preguntas.php' || $paginaActual == 'editar_pregunta.php') {echo "class='activo'"; } ?>>Mis preguntas</a>
            <a href="../preguntas/nueva_pregunta.php" <?php if ($paginaActual == 'nueva_pregunta.php') {echo "class='activo'"; } ?>>Hacer una pregunta</a>
            <a href="../amigos/amigos.php" <?php if ($paginaActual == 'amigos.php' || $paginaActual == 'perfil.php' || $paginaActual == 'chat.php') {echo "class='activo'"; } ?>>Amigos</a>
        </nav>
    </aside>

    <main>
