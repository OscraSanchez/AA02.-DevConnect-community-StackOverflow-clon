<?php
include_once('../includes/comprobar_sesion.php');

// Se recuperan SOLO las preguntas del usuario que ha iniciado sesión,
// con su número de respuestas y de likes, de la más reciente a la más antigua
$sql = "SELECT p.id, p.titulo, p.fecha,
        (SELECT COUNT(*) FROM tbl_respuestas WHERE id_pregunta = p.id) AS num_respuestas,
        (SELECT COUNT(*) FROM tbl_likes_preguntas WHERE id_pregunta = p.id) AS likes
        FROM tbl_preguntas p
        WHERE p.id_usuario = :yo
        ORDER BY p.fecha DESC";
$stmt = $conn->prepare($sql);
$stmt->bindParam(':yo', $_SESSION['id_usuario']);
$stmt->execute();
$preguntas = $stmt->fetchAll(PDO::FETCH_ASSOC);

include_once('../includes/cabecera.php');
?>

<h1>Mis preguntas</h1>

<!-- Mensajes que llegan por GET desde actualizar_pregunta.php y eliminar_pregunta.php -->
<?php if (isset($_GET['editada'])) {echo "<p class='ok'>Pregunta actualizada correctamente.</p>"; } ?>
<?php if (isset($_GET['eliminada'])) {echo "<p class='ok'>Pregunta eliminada.</p>"; } ?>
<?php if (isset($_GET['noPermitido'])) {echo "<p class='error'>Solo puedes modificar tus propias preguntas.</p>"; } ?>

<?php
if (count($preguntas) == 0) {
    echo "<div class='vacio'>Todavía no has publicado ninguna pregunta. <a href='./nueva_pregunta.php'>Haz la primera</a>.</div>";
}

foreach ($preguntas as $pregunta) {
    echo "<div class='pregunta'>";

    // Contadores a la izquierda
    echo "<div class='contadores'>";
    echo "<span><strong>" . $pregunta['likes'] . "</strong> likes</span>";
    echo "<span><strong>" . $pregunta['num_respuestas'] . "</strong> respuestas</span>";
    echo "</div>";

    // Título y fecha
    echo "<div class='cuerpo'>";
    echo "<a class='titulo' href='./ver_pregunta.php?id=" . $pregunta['id'] . "'>" . Limpiar($pregunta['titulo']) . "</a>";
    echo "<span class='info'>Publicada el " . FormatoFecha($pregunta['fecha']) . "</span>";
    echo "</div>";

    // Botones: editar (enlace) y eliminar (formulario POST, nunca por GET)
    echo "<div class='acciones'>";
    echo "<a class='boton' href='./editar_pregunta.php?id=" . $pregunta['id'] . "'>Editar</a> ";
    echo "<form action='./eliminar_pregunta.php' method='post' class='en-linea'>";
    echo "<input type='hidden' name='id_pregunta' value='" . $pregunta['id'] . "'>";
    echo "<input type='submit' name='eliminar' value='Eliminar' class='peligro'>";
    echo "</form>";
    echo "</div>";

    echo "</div>";
}

include_once('../includes/pie.php');
