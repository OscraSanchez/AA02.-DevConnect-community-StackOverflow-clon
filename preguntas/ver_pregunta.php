<?php
// Muestra una pregunta con sus respuestas, los likes y el formulario para responder
include_once('../includes/comprobar_sesion.php');

// ID de la pregunta que llega por GET (si no llega, 0)
$idPregunta = isset($_GET['id']) ? $_GET['id'] : 0;

// Se recupera la pregunta con su autor y su número de likes
// yo_like vale 1 si el usuario conectado ya le ha dado like (para cambiar el botón)
$sql = "SELECT p.*, u.nombre_real,
        (SELECT COUNT(*) FROM tbl_likes_preguntas WHERE id_pregunta = p.id) AS likes,
        (SELECT COUNT(*) FROM tbl_likes_preguntas WHERE id_pregunta = p.id AND id_usuario = :yo) AS yo_like
        FROM tbl_preguntas p
        INNER JOIN tbl_usuarios u ON u.id = p.id_usuario
        WHERE p.id = :id";
$stmt = $conn->prepare($sql);
$stmt->bindParam(':id', $idPregunta);
$stmt->bindParam(':yo', $_SESSION['id_usuario']);
$stmt->execute();
$pregunta = $stmt->fetch(PDO::FETCH_ASSOC);

// Si la pregunta no existe, volvemos al listado (se hace antes de pintar nada en pantalla)
if (!$pregunta) {
    header('Location: ./preguntas.php');
    exit();
}

// Se recuperan las respuestas, de la más reciente a la más antigua
$sqlRespuestas = "SELECT r.*, u.nombre_real,
                  (SELECT COUNT(*) FROM tbl_likes_respuestas WHERE id_respuesta = r.id) AS likes,
                  (SELECT COUNT(*) FROM tbl_likes_respuestas WHERE id_respuesta = r.id AND id_usuario = :yo) AS yo_like
                  FROM tbl_respuestas r
                  INNER JOIN tbl_usuarios u ON u.id = r.id_usuario
                  WHERE r.id_pregunta = :id
                  ORDER BY r.fecha DESC";
$stmt2 = $conn->prepare($sqlRespuestas);
$stmt2->bindParam(':id', $idPregunta);
$stmt2->bindParam(':yo', $_SESSION['id_usuario']);
$stmt2->execute();
$respuestas = $stmt2->fetchAll(PDO::FETCH_ASSOC);

include_once('../includes/cabecera.php');
?>

<!-- ------------------ LA PREGUNTA ------------------ -->
<h1><?php echo Limpiar($pregunta['titulo']); ?></h1>

<div class="caja">
    <!-- nl2br respeta los saltos de línea que escribió el usuario -->
    <p><?php echo nl2br(Limpiar($pregunta['descripcion'])); ?></p>

    <!-- archivos adjuntos de la pregunta (función de funciones.php) -->
    <?php MostrarAdjuntos($conn, 'pregunta', $pregunta['id']); ?>

    <!-- autor y fecha -->
    <p class="info">
        Publicada por
        <a href="../amigos/perfil.php?id=<?php echo $pregunta['id_usuario']; ?>"><?php echo Limpiar($pregunta['nombre_real']); ?></a>
        el <?php echo FormatoFecha($pregunta['fecha']); ?>
    </p>

    <!-- LIKE a la pregunta: si ya le he dado like sale "Quitar me gusta" -->
    <form action="./dar_like.php" method="post" class="en-linea">
        <input type="hidden" name="tipo" value="pregunta">
        <input type="hidden" name="id" value="<?php echo $pregunta['id']; ?>">
        <input type="hidden" name="id_pregunta" value="<?php echo $pregunta['id']; ?>">
        <?php if ($pregunta['yo_like'] > 0) { ?>
        <input type="submit" value="Quitar me gusta (<?php echo $pregunta['likes']; ?>)" class="quitar">
        <?php } else { ?>
        <input type="submit" value="Me gusta (<?php echo $pregunta['likes']; ?>)">
        <?php } ?>
    </form>

    <!-- Solo el autor ve los botones de editar y eliminar -->
    <?php if ($pregunta['id_usuario'] == $_SESSION['id_usuario']) { ?>
        <a class="boton" href="./editar_pregunta.php?id=<?php echo $pregunta['id']; ?>">Editar</a>
        <form action="./eliminar_pregunta.php" method="post" class="en-linea">
            <input type="hidden" name="id" value="<?php echo $pregunta['id']; ?>">
            <input type="submit" value="Eliminar" class="peligro">
        </form>
    <?php } ?>
</div>


<!-- ------------------ RESPUESTAS ------------------ -->
<!-- count cuenta cuántas respuestas hay en el array -->
<h2><?php echo count($respuestas); ?> respuestas</h2>

<?php
// cada respuesta con su texto, adjuntos, autor, fecha y botón de like
foreach ($respuestas as $respuesta) {
    echo "<div class='respuesta'>";
    echo "<p>" . nl2br(Limpiar($respuesta['texto'])) . "</p>";

    MostrarAdjuntos($conn, 'respuesta', $respuesta['id']);

    echo "<p class='info'>";
    echo "Respondida por <a href='../amigos/perfil.php?id=" . $respuesta['id_usuario'] . "'>" . Limpiar($respuesta['nombre_real']) . "</a>";
    echo " el " . FormatoFecha($respuesta['fecha']);
    echo "</p>";

    // LIKE a la respuesta
    echo "<form action='./dar_like.php' method='post' class='en-linea'>";
    echo "<input type='hidden' name='tipo' value='respuesta'>";
    echo "<input type='hidden' name='id' value='" . $respuesta['id'] . "'>";
    echo "<input type='hidden' name='id_pregunta' value='" . $pregunta['id'] . "'>";
    if ($respuesta['yo_like'] > 0) {
        echo "<input type='submit' value='Quitar me gusta (" . $respuesta['likes'] . ")' class='quitar'>";
    } else {
        echo "<input type='submit' value='Me gusta (" . $respuesta['likes'] . ")'>";
    }
    echo "</form>";
    echo "</div>";
}
?>

<!-- ------------------ FORMULARIO PARA RESPONDER ------------------ -->
<h2>Tu respuesta</h2>

<?php
// errores que llegan desde guardar_respuesta.php
if (isset($_GET['respuestaVacia'])) {
    echo "<p class='error'>Has de escribir una respuesta.</p>";
}
if (isset($_GET['respuestaLarga'])) {
    echo "<p class='error'>La respuesta no puede pasar de 500 caracteres.</p>";
}
?>

<!-- el id de la pregunta va oculto para saber a qué pregunta pertenece la respuesta -->
<form action="./guardar_respuesta.php" method="post" enctype="multipart/form-data" class="caja">
    <input type="hidden" name="id_pregunta" value="<?php echo $pregunta['id']; ?>">

    <label for="texto">Respuesta (máximo 500 caracteres):</label><br>
    <textarea id="texto" name="texto" rows="5" cols="60" maxlength="500" required></textarea><br><br>

    <label for="adjuntos">Adjuntos:</label><br>
    <input type="file" id="adjuntos" name="adjuntos[]" multiple><br><br>

    <input type="submit" value="Responder" name="responder">
</form>

<?php include_once('../includes/pie.php'); ?>
