<?php
// Chat privado con un amigo
include_once('../includes/comprobar_sesion.php');

// id del amigo con el que hablamos (llega por la url)
$idAmigo = isset($_GET['id']) ? $_GET['id'] : 0;

// Solo se puede chatear con amigos (amistad aceptada)
// SonAmigos está en funciones.php y devuelve true o false
if (!SonAmigos($conn, $_SESSION['id_usuario'], $idAmigo)) {
    header('Location: ./amigos.php');
    exit();
}

// Nombre del amigo
$stmt = $conn->prepare("SELECT nombre_real FROM tbl_usuarios WHERE id = :id");
$stmt->bindParam(':id', $idAmigo);
$stmt->execute();
$amigo = $stmt->fetch(PDO::FETCH_ASSOC); // solo una fila

// Mensajes entre los dos (en los dos sentidos), del más antiguo al más reciente como en un chat
$sql = "SELECT id_emisor, texto, fecha FROM tbl_mensajes
        WHERE (id_emisor = :yo1 AND id_receptor = :amigo1)
        OR (id_emisor = :amigo2 AND id_receptor = :yo2)
        ORDER BY fecha ASC, id ASC";
$stmt = $conn->prepare($sql);
$stmt->bindParam(':yo1', $_SESSION['id_usuario']);
$stmt->bindParam(':amigo1', $idAmigo);
$stmt->bindParam(':amigo2', $idAmigo);
$stmt->bindParam(':yo2', $_SESSION['id_usuario']);
$stmt->execute();
$mensajes = $stmt->fetchAll(PDO::FETCH_ASSOC); // todos los mensajes en un array

include_once('../includes/cabecera.php');
?>

<h1>Chat con <?php echo Limpiar($amigo['nombre_real']); ?></h1>

<!-- como no usamos JavaScript, para ver mensajes nuevos se recarga la página con este enlace -->
<p><a href="./chat.php?id=<?php echo $idAmigo; ?>">Actualizar mensajes</a></p>

<div class="chat">
<?php
if (count($mensajes) == 0) {
    echo "<p class='info'>Todavía no hay mensajes. ¡Saluda!</p>";
}

foreach ($mensajes as $mensaje) {
    // Mis mensajes salen a la derecha y los del amigo a la izquierda
    if ($mensaje['id_emisor'] == $_SESSION['id_usuario']) {
        echo "<div class='mensaje mio'>";
    } else {
        echo "<div class='mensaje'>";
    }
    // texto del mensaje y la fecha debajo
    echo Limpiar($mensaje['texto']) . "<br><span class='info'>" . FormatoFecha($mensaje['fecha']) . "</span>";
    echo "</div>";
}
?>
</div>

<?php
// error que llega desde enviar_mensaje.php si el mensaje está vacío
if (isset($_GET['mensajeVacio'])) {
    echo "<p class='error'>Escribe un mensaje.</p>";
}
?>

<!-- formulario para escribir un mensaje nuevo -->
<form action="./enviar_mensaje.php" method="post" class="caja">
    <input type="hidden" name="id_amigo" value="<?php echo $idAmigo; ?>">
    <input type="text" name="texto" maxlength="500" size="60" placeholder="Escribe un mensaje" required>
    <input type="submit" value="Enviar" name="enviar">
</form>

<?php include_once('../includes/pie.php'); ?>
