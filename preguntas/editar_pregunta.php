<?php
// pagina para editar una pregunta: muestra el formulario relleno con los datos actuales

// comprobamos que el usuario ha iniciado sesion (y nos trae $conn y las funciones)
include_once('../includes/comprobar_sesion.php');

// cogemos el id de la pregunta de la url (editar_pregunta.php?id=5)
// isset(...) ? ... : 0 es un if corto: si viene el id lo cogemos y si no ponemos 0
$idPregunta = isset($_GET['id']) ? $_GET['id'] : 0;

// buscamos la pregunta pero solo si es del usuario logueado (id_usuario = :yo)
// asi nadie puede editar una pregunta de otro cambiando el numero de la url
$sql = "SELECT * FROM tbl_preguntas WHERE id = :id AND id_usuario = :yo";
$stmt = $conn->prepare($sql); // preparamos la consulta
$stmt->bindParam(':id', $idPregunta); // id de la pregunta
$stmt->bindParam(':yo', $_SESSION['id_usuario']); // id del usuario conectado
$stmt->execute(); // ejecutamos
$pregunta = $stmt->fetch(PDO::FETCH_ASSOC); // fetch coge una sola fila (o false si no hay)

// si no la encuentra (no existe o no es suya) lo mandamos a mis preguntas con un aviso
// esto se hace antes de pintar nada, porque header() no funciona si ya se ha escrito HTML
if (!$pregunta) {
    header('Location: ./mis_preguntas.php?noPermitido=true');
    exit(); // paramos aqui para que no siga ejecutando
}

// pintamos la cabecera (barra de arriba y menu lateral)
include_once('../includes/cabecera.php');
?>

<h1>Editar pregunta</h1>

<?php
// errores que vienen de actualizar_pregunta.php si algo estaba mal
if (isset($_GET['tituloVacio'])) { // no ha escrito titulo
    echo "<p class='error'>El título no puede estar vacío.</p>";
}
if (isset($_GET['tituloMal'])) { // titulo de mas de 150 caracteres
    echo "<p class='error'>El título es demasiado largo (máximo 150).</p>";
}
if (isset($_GET['descripcionVacia'])) { // no ha escrito descripcion
    echo "<p class='error'>La descripción no puede estar vacía.</p>";
}
?>

<!-- el formulario se envia a actualizar_pregunta.php, que es quien guarda los cambios -->
<!-- el enctype="multipart/form-data" hace falta para poder enviar archivos -->
<form action="./actualizar_pregunta.php" method="post" enctype="multipart/form-data" class="formulario">

    <!-- el id va oculto para saber que pregunta estamos editando -->
    <input type="hidden" name="id_pregunta" value="<?php echo $pregunta['id']; ?>">

    <!-- titulo: sale relleno con el que ya tenia (maxlength 150 igual que en la base de datos) -->
    <label for="titulo">Título</label>
    <input type="text" id="titulo" name="titulo" maxlength="150" required value="<?php echo Limpiar($pregunta['titulo']); ?>">

    <!-- descripcion: tambien sale rellena con la que ya tenia -->
    <label for="descripcion">Descripción</label>
    <textarea id="descripcion" name="descripcion" rows="8" required><?php echo Limpiar($pregunta['descripcion']); ?></textarea>

    <!-- archivos que ya tiene la pregunta (la funcion esta en funciones.php) -->
    <label>Archivos adjuntos actuales</label>
    <?php MostrarAdjuntos($conn, "pregunta", $pregunta['id']); ?>

    <!-- para añadir archivos nuevos: con [] y multiple se pueden elegir varios a la vez -->
    <label for="adjuntos">Añadir más archivos (jpg, png, gif, pdf, txt, zip · máx. 2 MB)</label>
    <input type="file" id="adjuntos" name="adjuntos[]" multiple>

    <div class="acciones">
        <!-- el name="actualizar" lo usa actualizar_pregunta.php para saber que venimos de aqui -->
        <input type="submit" name="actualizar" value="Guardar cambios">
        <!-- cancelar vuelve a mis preguntas sin guardar nada -->
        <a class="boton secundario" href="./mis_preguntas.php">Cancelar</a>
    </div>
</form>

<!-- pintamos el pie (cierra el main y el html) -->
<?php include_once('../includes/pie.php'); ?>
