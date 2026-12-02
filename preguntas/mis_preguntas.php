<?php
// pagina "Mis preguntas": salen solo las preguntas que ha publicado el usuario conectado

// comprobamos que el usuario ha iniciado sesion (si no, lo manda al login)
// este archivo tambien nos trae la conexion ($conn) y las funciones
include_once('../includes/comprobar_sesion.php');

// consulta para sacar las preguntas del usuario logueado
// las dos subconsultas (SELECT COUNT...) cuentan cuantas respuestas y likes tiene cada pregunta
// ORDER BY p.fecha DESC las ordena de la mas nueva a la mas vieja
$sql = "SELECT p.id, p.titulo, p.fecha,
        (SELECT COUNT(*) FROM tbl_respuestas WHERE id_pregunta = p.id) AS num_respuestas,
        (SELECT COUNT(*) FROM tbl_likes_preguntas WHERE id_pregunta = p.id) AS likes
        FROM tbl_preguntas p
        WHERE p.id_usuario = :yo
        ORDER BY p.fecha DESC";
$stmt = $conn->prepare($sql); // preparamos la consulta (evita inyeccion SQL)
$stmt->bindParam(':yo', $_SESSION['id_usuario']); // :yo es el id del usuario que tiene la sesion
$stmt->execute(); // la ejecutamos
$preguntas = $stmt->fetchAll(PDO::FETCH_ASSOC); // guardamos todas las filas en un array

// pintamos la cabecera (barra de arriba y menu lateral)
include_once('../includes/cabecera.php');
?>

<h1>Mis preguntas</h1>

<?php
// mensajes que llegan por la url despues de editar o borrar
if (isset($_GET['editada'])) { // viene de actualizar_pregunta.php
    echo "<p class='ok'>Pregunta actualizada correctamente.</p>";
}
if (isset($_GET['eliminada'])) { // viene de eliminar_pregunta.php
    echo "<p class='ok'>Pregunta eliminada.</p>";
}
if (isset($_GET['noPermitido'])) { // alguien ha intentado editar una pregunta que no es suya
    echo "<p class='error'>Solo puedes modificar tus propias preguntas.</p>";
}
?>

<?php
// si no tiene ninguna pregunta mostramos un aviso con enlace para crear una
if (count($preguntas) == 0) {
    echo "<div class='vacio'>Todavía no has publicado ninguna pregunta. <a href='./nueva_pregunta.php'>Haz la primera</a>.</div>";
}

// recorremos el array y pintamos una caja por cada pregunta
foreach ($preguntas as $pregunta) {
    echo "<div class='pregunta'>"; // abre la caja de la pregunta

    // contadores de likes y respuestas (salen de las subconsultas de arriba)
    echo "<div class='contadores'>";
    echo "<span><strong>" . $pregunta['likes'] . "</strong> likes</span>";
    echo "<span><strong>" . $pregunta['num_respuestas'] . "</strong> respuestas</span>";
    echo "</div>";

    // titulo con enlace para ver la pregunta entera (le pasamos el id por la url)
    echo "<div class='cuerpo'>";
    echo "<a class='titulo' href='./ver_pregunta.php?id=" . $pregunta['id'] . "'>" . Limpiar($pregunta['titulo']) . "</a>";
    // fecha de publicacion con formato dd/mm/aaaa hh:mm
    echo "<span class='info'>Publicada el " . FormatoFecha($pregunta['fecha']) . "</span>";
    echo "</div>";

    // botones de editar y eliminar
    echo "<div class='acciones'>";
    // editar es un enlace normal que lleva el id de la pregunta
    echo "<a class='boton' href='./editar_pregunta.php?id=" . $pregunta['id'] . "'>Editar</a> ";
    // eliminar va en un formulario POST para que no se pueda borrar solo escribiendo la url
    echo "<form action='./eliminar_pregunta.php' method='post' class='en-linea'>";
    echo "<input type='hidden' name='id' value='" . $pregunta['id'] . "'>"; // id oculto de la pregunta a borrar
    echo "<input type='submit' name='eliminar' value='Eliminar' class='peligro'>";
    echo "</form>";
    echo "</div>";

    echo "</div>"; // cierra la caja de la pregunta
}

// pintamos el pie (cierra el main y el html)
include_once('../includes/pie.php');
