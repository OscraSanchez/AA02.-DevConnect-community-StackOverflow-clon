<?php
// comprobamos que el usuario ha iniciado sesion
include_once('../includes/comprobar_sesion.php');

// cogemos el id de la pregunta de la url, si no viene ponemos 0
$idPregunta = isset($_GET['id']) ? $_GET['id'] : 0;

// buscamos la pregunta pero solo si es del usuario logueado
// asi nadie puede editar una pregunta de otro cambiando el id en la url
$sql = "SELECT * FROM tbl_preguntas WHERE id = :id AND id_usuario = :yo";
$stmt = $conn->prepare($sql);
$stmt->bindParam(':id', $idPregunta);
$stmt->bindParam(':yo', $_SESSION['id_usuario']);
$stmt->execute();
$pregunta = $stmt->fetch(PDO::FETCH_ASSOC);

// si no la encuentra (no existe o no es suya) lo mandamos a mis preguntas
if (!$pregunta) {
    header('Location: ./mis_preguntas.php?noPermitido=true');
    exit();
}

include_once('../includes/cabecera.php');
?>

<h1>Editar pregunta</h1>

<!-- errores que vienen de actualizar_pregunta.php -->
<?php if (isset($_GET['tituloVacio'])) {echo "<p class='error'>El título no puede estar vacío.</p>"; } ?>
<?php if (isset($_GET['tituloMal'])) {echo "<p class='error'>El título es demasiado largo (máximo 150).</p>"; } ?>
<?php if (isset($_GET['descripcionVacia'])) {echo "<p class='error'>La descripción no puede estar vacía.</p>"; } ?>

<!-- el enctype hace falta para poder enviar archivos -->
<form action="./actualizar_pregunta.php" method="post" enctype="multipart/form-data" class="formulario">
    <!-- el id va oculto para saber que pregunta estamos editando -->
    <input type="hidden" name="id_pregunta" value="<?php echo $pregunta['id']; ?>">

    <!-- el formulario sale relleno con lo que ya tenia la pregunta -->
    <label for="titulo">Título</label>
    <input type="text" id="titulo" name="titulo" maxlength="150" required value="<?php echo Limpiar($pregunta['titulo']); ?>">

    <label for="descripcion">Descripción</label>
    <textarea id="descripcion" name="descripcion" rows="8" required><?php echo Limpiar($pregunta['descripcion']); ?></textarea>

    <!-- archivos que ya tiene la pregunta -->
    <label>Archivos adjuntos actuales</label>
    <?php MostrarAdjuntos($conn, "pregunta", $pregunta['id']); ?>

    <!-- con [] y multiple se pueden subir varios archivos -->
    <label for="adjuntos">Añadir más archivos (jpg, png, gif, pdf, txt, zip · máx. 2 MB)</label>
    <input type="file" id="adjuntos" name="adjuntos[]" multiple>

    <div class="acciones">
        <input type="submit" name="actualizar" value="Guardar cambios">
        <a class="boton secundario" href="./mis_preguntas.php">Cancelar</a>
    </div>
</form>

<?php include_once('../includes/pie.php'); ?>
