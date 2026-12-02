<?php
// pagina de perfil de un usuario: sus datos, la relacion de amistad contigo y sus preguntas

// comprobamos que el usuario ha iniciado sesion (y nos trae $conn y las funciones)
include_once('../includes/comprobar_sesion.php');

// cogemos el id del usuario que queremos ver de la url (perfil.php?id=3), si no viene ponemos 0
$idPerfil = isset($_GET['id']) ? $_GET['id'] : 0;

// 1) sacamos los datos del usuario (no cogemos el email ni la contraseña porque no hacen falta)
$sql = "SELECT id, username, nombre_real FROM tbl_usuarios WHERE id = :id";
$stmt = $conn->prepare($sql); // preparamos la consulta
$stmt->bindParam(':id', $idPerfil); // id del perfil que queremos ver
$stmt->execute(); // ejecutamos
$usuario = $stmt->fetch(PDO::FETCH_ASSOC); // una sola fila (o false si no existe)

// si el usuario no existe volvemos a amigos (antes de pintar nada)
if (!$usuario) {
    header('Location: ./amigos.php');
    exit();
}

// miramos si el perfil es el mio (true o false)
$esMiPerfil = ($usuario['id'] == $_SESSION['id_usuario']);

// 2) miramos si hay amistad o solicitud con este usuario
// se mira en los dos sentidos: si la envie yo o si me la envio el
// por eso cada id sale dos veces (:yo1, :yo2, :otro1, :otro2), PDO no deja repetir el mismo nombre
$sql = "SELECT id_solicitante, estado FROM tbl_amistades
        WHERE (id_solicitante = :yo1 AND id_destinatario = :otro1)
        OR (id_solicitante = :otro2 AND id_destinatario = :yo2)";
$stmt = $conn->prepare($sql);
$stmt->bindParam(':yo1', $_SESSION['id_usuario']); // yo
$stmt->bindParam(':yo2', $_SESSION['id_usuario']);
$stmt->bindParam(':otro1', $usuario['id']); // el usuario del perfil
$stmt->bindParam(':otro2', $usuario['id']);
$stmt->execute();
$amistad = $stmt->fetch(PDO::FETCH_ASSOC); // false si no hay nada entre los dos

// 3) sacamos las preguntas que ha publicado este usuario
// con subconsultas contamos sus respuestas y sus likes, y las ordenamos de la mas nueva a la mas vieja
$sql = "SELECT p.id, p.titulo, p.fecha,
        (SELECT COUNT(*) FROM tbl_respuestas WHERE id_pregunta = p.id) AS num_respuestas,
        (SELECT COUNT(*) FROM tbl_likes_preguntas WHERE id_pregunta = p.id) AS likes
        FROM tbl_preguntas p
        WHERE p.id_usuario = :id
        ORDER BY p.fecha DESC";
$stmt = $conn->prepare($sql);
$stmt->bindParam(':id', $usuario['id']);
$stmt->execute();
$preguntas = $stmt->fetchAll(PDO::FETCH_ASSOC); // fetchAll coge todas las filas en un array

// pintamos la cabecera (barra de arriba y menu lateral)
include_once('../includes/cabecera.php');
?>

<!-- parte de arriba del perfil: avatar, nombre y username -->
<div class="perfil">
    <!-- el avatar es la primera letra del nombre (funcion Inicial de funciones.php) -->
    <span class="avatar grande"><?php echo Inicial($usuario['nombre_real']); ?></span>
    <div>
        <!-- Limpiar evita que se pueda meter codigo HTML en el nombre -->
        <h1><?php echo Limpiar($usuario['nombre_real']); ?></h1>
        <!-- username y cuantas preguntas tiene (count cuenta los elementos del array) -->
        <span class="info">@<?php echo Limpiar($usuario['username']); ?> · <?php echo count($preguntas); ?> preguntas</span>
    </div>

    <div class="acciones">
        <?php
        // segun la amistad que haya mostramos un boton u otro
        if ($esMiPerfil) {
            // es mi perfil: no tiene sentido agregarme a mi mismo
            echo "<span class='etiqueta'>Este es tu perfil</span>";
        } else if (!$amistad) {
            // no hay nada entre los dos: boton para enviar solicitud
            echo "<form action='./solicitar_amistad.php' method='post' class='en-linea'>";
            echo "<input type='hidden' name='id_destinatario' value='" . $usuario['id'] . "'>"; // a quien se la envio
            echo "<input type='submit' value='Enviar solicitud de amistad'>";
            echo "</form>";
        } else if ($amistad['estado'] == 'pendiente' && $amistad['id_solicitante'] == $_SESSION['id_usuario']) {
            // la solicitud la he enviado yo y el aun no ha contestado
            echo "<span class='etiqueta'>Solicitud enviada</span>";
        } else if ($amistad['estado'] == 'pendiente') {
            // me la ha enviado el a mi: la contesto desde la pagina de amigos
            echo "<a class='boton' href='./amigos.php'>Responder solicitud</a>";
        } else {
            // el estado es 'aceptada': somos amigos y se puede abrir el chat
            echo "<span class='etiqueta verde'>Sois amigos</span> ";
            echo "<a class='boton' href='./chat.php?id=" . $usuario['id'] . "'>Chat</a>";
        }
        ?>
    </div>
</div>

<!-- lista de preguntas del usuario -->
<h2>Preguntas publicadas</h2>
<?php
// si no tiene preguntas mostramos un aviso
if (count($preguntas) == 0) {
    echo "<div class='vacio'>Este usuario todavía no ha publicado preguntas.</div>";
}

// una caja por cada pregunta
foreach ($preguntas as $pregunta) {
    echo "<div class='pregunta'>"; // abre la caja

    // contadores de likes y respuestas
    echo "<div class='contadores'>";
    echo "<span><strong>" . $pregunta['likes'] . "</strong> likes</span>";
    echo "<span><strong>" . $pregunta['num_respuestas'] . "</strong> respuestas</span>";
    echo "</div>";

    // titulo con enlace para verla (esta en la carpeta preguntas, por eso el ../) y la fecha
    echo "<div class='cuerpo'>";
    echo "<a class='titulo' href='../preguntas/ver_pregunta.php?id=" . $pregunta['id'] . "'>" . Limpiar($pregunta['titulo']) . "</a>";
    echo "<span class='info'>Publicada el " . FormatoFecha($pregunta['fecha']) . "</span>";
    echo "</div>";

    echo "</div>"; // cierra la caja
}

// pintamos el pie (cierra el main y el html)
include_once('../includes/pie.php');
