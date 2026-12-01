<?php
// comprobamos que el usuario ha iniciado sesion
include_once('../includes/comprobar_sesion.php');

// sacamos todas las preguntas del usuario logueado
// tambien contamos cuantas respuestas y likes tiene cada una
// y las ordenamos de la mas nueva a la mas vieja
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

<!-- mensajes que llegan por la url despues de editar o borrar -->
<?php if (isset($_GET['editada'])) {echo "<p class='ok'>Pregunta actualizada correctamente.</p>"; } ?>
<?php if (isset($_GET['eliminada'])) {echo "<p class='ok'>Pregunta eliminada.</p>"; } ?>
<?php if (isset($_GET['noPermitido'])) {echo "<p class='error'>Solo puedes modificar tus propias preguntas.</p>"; } ?>

<?php
// si no tiene preguntas mostramos un aviso
if (count($preguntas) == 0) {
    echo "<div class='vacio'>Todavía no has publicado ninguna pregunta. <a href='./nueva_pregunta.php'>Haz la primera</a>.</div>";
}

// recorremos las preguntas y pintamos una caja por cada una
foreach ($preguntas as $pregunta) {
    echo "<div class='pregunta'>";

    // likes y respuestas
    echo "<div class='contadores'>";
    echo "<span><strong>" . $pregunta['likes'] . "</strong> likes</span>";
    echo "<span><strong>" . $pregunta['num_respuestas'] . "</strong> respuestas</span>";
    echo "</div>";

    // titulo (con enlace para verla) y fecha
    echo "<div class='cuerpo'>";
    echo "<a class='titulo' href='./ver_pregunta.php?id=" . $pregunta['id'] . "'>" . Limpiar($pregunta['titulo']) . "</a>";
    echo "<span class='info'>Publicada el " . FormatoFecha($pregunta['fecha']) . "</span>";
    echo "</div>";

    // boton editar y boton eliminar
    // eliminar va por POST para que no se pueda borrar solo poniendo la url
    echo "<div class='acciones'>";
    echo "<a class='boton' href='./editar_pregunta.php?id=" . $pregunta['id'] . "'>Editar</a> ";
    echo "<form action='./eliminar_pregunta.php' method='post' class='en-linea'>";
    echo "<input type='hidden' name='id' value='" . $pregunta['id'] . "'>";
    echo "<input type='submit' name='eliminar' value='Eliminar' class='peligro'>";
    echo "</form>";
    echo "</div>";

    echo "</div>";
}

include_once('../includes/pie.php');
