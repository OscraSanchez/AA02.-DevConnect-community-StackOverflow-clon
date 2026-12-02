<?php
// Formulario para publicar una pregunta nueva
include_once('../includes/comprobar_sesion.php');
include_once('../includes/cabecera.php');

// si hubo un error, guardar_pregunta.php nos devuelve lo escrito para no perderlo
$titulo = "";
$descripcion = "";

if (isset($_GET['titulo'])) {
    $titulo = $_GET['titulo'];
}
if (isset($_GET['descripcion'])) {
    $descripcion = $_GET['descripcion'];
}
?>

<h1>Hacer una pregunta</h1>

<?php
// errores que llegan desde guardar_pregunta.php
if (isset($_GET['tituloVacio'])) {
    echo "<p class='error'>Has de escribir un título.</p>";
}
if (isset($_GET['tituloMal'])) {
    echo "<p class='error'>El título es demasiado largo (máximo 150 caracteres).</p>";
}
if (isset($_GET['descripcionVacia'])) {
    echo "<p class='error'>Has de escribir la descripción.</p>";
}
?>

<!-- enctype="multipart/form-data" es necesario para poder subir archivos -->
<form action="./guardar_pregunta.php" method="post" enctype="multipart/form-data" class="caja">

    <label for="titulo">Título:</label><br>
    <input type="text" id="titulo" name="titulo" maxlength="150" size="60" required value="<?php echo Limpiar($titulo); ?>"><br><br>

    <label for="descripcion">Descripción:</label><br>
    <textarea id="descripcion" name="descripcion" rows="8" cols="60" required><?php echo Limpiar($descripcion); ?></textarea><br><br>

    <!-- adjuntos[] con multiple deja elegir varios archivos a la vez -->
    <label for="adjuntos">Adjuntos (jpg, png, gif, pdf, txt, zip - máx. 2 MB cada uno):</label><br>
    <input type="file" id="adjuntos" name="adjuntos[]" multiple><br><br>

    <!-- el name="publicar" lo comprueba guardar_pregunta.php -->
    <input type="submit" value="Publicar pregunta" name="publicar">
</form>

<?php include_once('../includes/pie.php'); ?>
