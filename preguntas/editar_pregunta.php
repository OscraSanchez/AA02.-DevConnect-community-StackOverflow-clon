<?php
include_once('../includes/comprobar_sesion.php');

// ID de la pregunta que llega por GET (si no llega, 0)
$idPregunta = isset($_GET['id']) ? $_GET['id'] : 0;

// Se busca la pregunta, pero SOLO si es del usuario que ha iniciado sesión.
// Así nadie puede editar una pregunta ajena cambiando el id de la URL.
$sql = "SELECT * FROM tbl_preguntas WHERE id = :id AND id_usuario = :yo";
$stmt = $conn->prepare($sql);
$stmt->bindParam(':id', $idPregunta);
$stmt->bindParam(':yo', $_SESSION['id_usuario']);
$stmt->execute();
$pregunta = $stmt->fetch(PDO::FETCH_ASSOC);

// Si no existe o no es suya, volvemos a "Mis preguntas" (antes de pintar nada)
if (!$pregunta) {
    header('Location: ./mis_preguntas.php?noPermitido=true');
    exit();
}

include_once('../includes/cabecera.php');
?>

<h1>Editar pregunta</h1>

<!-- Los errores llegan por GET desde actualizar_pregunta.php -->
<?php if (isset($_GET['tituloVacio'])) {echo "<p class='error'>El título no puede estar vacío.</p>"; } ?>
<?php if (isset($_GET['tituloMal'])) {echo "<p class='error'>El título es demasiado largo (máximo 150).</p>"; } ?>
<?php if (isset($_GET['descripcionVacia'])) {echo "<p class='error'>La descripción no puede estar vacía.</p>"; } ?>

<!-- enctype multipart/form-data es obligatorio para poder enviar archivos -->
<form action="./actualizar_pregunta.php" method="post" enctype="multipart/form-data" class="formulario">
    <input type="hidden" name="id_pregunta" value="<?php echo $pregunta['id']; ?>">

    <label for="titulo">Título</label>
    <input type="text" id="titulo" name="titulo" maxlength="150" required value="<?php echo Limpiar($pregunta['titulo']); ?>">

    <label for="descripcion">Descripción</label>
    <textarea id="descripcion" name="descripcion" rows="8" required><?php echo Limpiar($pregunta['descripcion']); ?></textarea>

    <!-- Adjuntos que ya tiene la pregunta -->
    <label>Archivos adjuntos actuales</label>
    <?php MostrarAdjuntos($conn, "pregunta", $pregunta['id']); ?>

    <!-- name con [] y multiple para poder subir varios archivos a la vez -->
    <label for="adjuntos">Añadir más archivos (jpg, png, gif, pdf, txt, zip · máx. 2 MB)</label>
    <input type="file" id="adjuntos" name="adjuntos[]" multiple>

    <div class="acciones">
        <input type="submit" name="actualizar" value="Guardar cambios">
        <a class="boton secundario" href="./mis_preguntas.php">Cancelar</a>
    </div>
</form>

<?php include_once('../includes/pie.php'); ?>
