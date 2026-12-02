<?php
// Listado de todas las preguntas con el buscador por título
include_once('../includes/comprobar_sesion.php');
include_once('../includes/cabecera.php');

// Texto que se busca en el título (si no se ha buscado nada, queda vacío)
// isset(...) ? ... : "" es un if corto: si existe coge el valor y si no, texto vacío
$titulo = isset($_GET['titulo']) ? trim($_GET['titulo']) : "";

// Los % sirven para buscar "que contenga" con LIKE. Si no se escribe nada ("%%") salen todas las preguntas.
$buscarTitulo = "%" . $titulo . "%";

// Se recuperan las preguntas, de la más reciente a la más antigua.
// Con subconsultas se cuentan los likes y las respuestas de cada una.
$sql = "SELECT p.id, p.titulo, p.fecha, u.id AS id_autor, u.nombre_real,
        (SELECT COUNT(*) FROM tbl_likes_preguntas WHERE id_pregunta = p.id) AS likes,
        (SELECT COUNT(*) FROM tbl_respuestas WHERE id_pregunta = p.id) AS respuestas
        FROM tbl_preguntas p
        INNER JOIN tbl_usuarios u ON u.id = p.id_usuario
        WHERE p.titulo LIKE :titulo
        ORDER BY p.fecha DESC";
$stmt = $conn->prepare($sql);
$stmt->bindParam(':titulo', $buscarTitulo);
$stmt->execute();
$preguntas = $stmt->fetchAll(PDO::FETCH_ASSOC); // todas las preguntas en un array
?>

<div class="cabecera-pagina">
    <h1>Preguntas</h1>
    <a class="boton" href="./nueva_pregunta.php">+ Hacer una pregunta</a>
</div>

<!-- BUSCADOR DE PREGUNTAS (por título) -->
<!-- va por GET para que la búsqueda salga en la url -->
<form action="./preguntas.php" method="get" class="buscador">
    <input type="text" name="titulo" maxlength="150" placeholder="Buscar preguntas por título..." value="<?php echo Limpiar($titulo); ?>">
    <input type="submit" value="Buscar" name="buscar">
</form>

<?php
// mensaje que llega desde eliminar_pregunta.php
if (isset($_GET['eliminada'])) {
    echo "<p class='ok'>Pregunta eliminada.</p>";
}
?>

<?php
// si se ha buscado algo, se dice cuántos resultados hay y un enlace para quitar el filtro
if ($titulo != "") {
    echo "<p class='info'>";
    echo count($preguntas) . " resultado(s) para <strong>" . Limpiar($titulo) . "</strong>";
    echo " - <a href='./preguntas.php'>Ver todas</a>";
    echo "</p>";
}

if (count($preguntas) == 0) {
    echo "<div class='vacio'>No hay preguntas que mostrar.</div>";
}

// una caja por cada pregunta
foreach ($preguntas as $pregunta) {
    echo "<div class='pregunta'>";

    // likes y número de respuestas
    echo "<div class='estadisticas'>";
    echo "<span>" . $pregunta['likes'] . " likes</span>";
    echo "<span class='respuestas'>" . $pregunta['respuestas'] . " respuestas</span>";
    echo "</div>";

    // título (enlace para verla), autor (enlace a su perfil) y fecha
    echo "<div class='cuerpo'>";
    echo "<a class='titulo-pregunta' href='./ver_pregunta.php?id=" . $pregunta['id'] . "'>" . Limpiar($pregunta['titulo']) . "</a>";
    echo "<span class='info'>";
    echo "<span class='avatar mini'>" . Inicial($pregunta['nombre_real']) . "</span>";
    echo "<a href='../amigos/perfil.php?id=" . $pregunta['id_autor'] . "'>" . Limpiar($pregunta['nombre_real']) . "</a>";
    echo " · " . FormatoFecha($pregunta['fecha']);
    echo "</span>";
    echo "</div>";
    echo "</div>";
}

include_once('../includes/pie.php');
