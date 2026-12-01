<?php
include_once('../includes/comprobar_sesion.php');
include_once('../includes/cabecera.php');
?>

<h1>Hacer una pregunta</h1>

<?php if (isset($_GET['tituloVacio'])) {echo "<p class='error'>Has de escribir un título.</p>"; } ?>
<?php if (isset($_GET['tituloMal'])) {echo "<p class='error'>El título es demasiado largo (máximo 150 caracteres).</p>"; } ?>
<?php if (isset($_GET['descripcionVacia'])) {echo "<p class='error'>Has de escribir la descripción.</p>"; } ?>

<!-- enctype="multipart/form-data" es necesario para poder subir archivos -->
<form action="./guardar_pregunta.php" method="post" enctype="multipart/form-data" class="caja">

    <label for="titulo">Título:</label><br>
    <input type="text" id="titulo" name="titulo" maxlength="150" size="60" required value="<?php if (isset($_GET['titulo'])) {echo Limpiar($_GET['titulo']); } ?>"><br><br>

    <label for="descripcion">Descripción:</label><br>
    <textarea id="descripcion" name="descripcion" rows="8" cols="60" required><?php if (isset($_GET['descripcion'])) {echo Limpiar($_GET['descripcion']); } ?></textarea><br><br>

    <label for="adjuntos">Adjuntos (jpg, png, gif, pdf, txt, zip - máx. 2 MB cada uno):</label><br>
    <input type="file" id="adjuntos" name="adjuntos[]" multiple><br><br>

    <input type="submit" value="Publicar pregunta" name="publicar">
</form>

<?php include_once('../includes/pie.php'); ?>
