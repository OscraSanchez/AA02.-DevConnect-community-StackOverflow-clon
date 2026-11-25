<?php
include_once('../includes/comprobar_sesion.php');

// ID del usuario cuyo perfil queremos ver (si no llega, 0)
$idPerfil = isset($_GET['id']) ? $_GET['id'] : 0;

// ---------------- 1) DATOS DEL USUARIO ----------------
$sql = "SELECT id, username, nombre_real FROM tbl_usuarios WHERE id = :id";
$stmt = $conn->prepare($sql);
$stmt->bindParam(':id', $idPerfil);
$stmt->execute();
$usuario = $stmt->fetch(PDO::FETCH_ASSOC);

// Si el usuario no existe, volvemos a Amigos (antes de pintar nada)
if (!$usuario) {
    header('Location: ./amigos.php');
    exit();
}

// ¿Es mi propio perfil?
$esMiPerfil = ($usuario['id'] == $_SESSION['id_usuario']);

// ---------------- 2) RELACIÓN DE AMISTAD CON ESTE USUARIO ----------------
// Se busca en los dos sentidos (lo he enviado yo o me lo ha enviado él)
$sql = "SELECT id_solicitante, estado FROM tbl_amistades
        WHERE (id_solicitante = :yo1 AND id_destinatario = :otro1)
        OR (id_solicitante = :otro2 AND id_destinatario = :yo2)";
$stmt = $conn->prepare($sql);
$stmt->bindParam(':yo1', $_SESSION['id_usuario']);
$stmt->bindParam(':yo2', $_SESSION['id_usuario']);
$stmt->bindParam(':otro1', $usuario['id']);
$stmt->bindParam(':otro2', $usuario['id']);
$stmt->execute();
$amistad = $stmt->fetch(PDO::FETCH_ASSOC);

// ---------------- 3) PREGUNTAS PUBLICADAS POR ESTE USUARIO ----------------
$sql = "SELECT p.id, p.titulo, p.fecha,
        (SELECT COUNT(*) FROM tbl_respuestas WHERE id_pregunta = p.id) AS num_respuestas,
        (SELECT COUNT(*) FROM tbl_likes_preguntas WHERE id_pregunta = p.id) AS likes
        FROM tbl_preguntas p
        WHERE p.id_usuario = :id
        ORDER BY p.fecha DESC";
$stmt = $conn->prepare($sql);
$stmt->bindParam(':id', $usuario['id']);
$stmt->execute();
$preguntas = $stmt->fetchAll(PDO::FETCH_ASSOC);

include_once('../includes/cabecera.php');
?>

<!-- ------------------ CABECERA DEL PERFIL ------------------ -->
<div class="perfil">
    <span class="avatar grande"><?php echo Inicial($usuario['nombre_real']); ?></span>
    <div>
        <h1><?php echo Limpiar($usuario['nombre_real']); ?></h1>
        <span class="info">@<?php echo Limpiar($usuario['username']); ?> · <?php echo count($preguntas); ?> preguntas</span>
    </div>

    <div class="acciones">
        <?php
        // Según la relación de amistad se muestra una cosa u otra
        if ($esMiPerfil) {
            echo "<span class='etiqueta'>Este es tu perfil</span>";
        } else if (!$amistad) {
            // No hay relación: botón para enviar solicitud
            echo "<form action='./solicitar_amistad.php' method='post' class='en-linea'>";
            echo "<input type='hidden' name='id_destinatario' value='" . $usuario['id'] . "'>";
            echo "<input type='submit' value='Enviar solicitud de amistad'>";
            echo "</form>";
        } else if ($amistad['estado'] == 'pendiente' && $amistad['id_solicitante'] == $_SESSION['id_usuario']) {
            echo "<span class='etiqueta'>Solicitud enviada</span>";
        } else if ($amistad['estado'] == 'pendiente') {
            // Me la ha enviado él: se responde desde la página de Amigos
            echo "<a class='boton' href='./amigos.php'>Responder solicitud</a>";
        } else {
            echo "<span class='etiqueta verde'>Sois amigos</span> ";
            echo "<a class='boton' href='./chat.php?id=" . $usuario['id'] . "'>Chat</a>";
        }
        ?>
    </div>
</div>

<!-- ------------------ PREGUNTAS DEL USUARIO ------------------ -->
<h2>Preguntas publicadas</h2>
<?php
if (count($preguntas) == 0) {
    echo "<div class='vacio'>Este usuario todavía no ha publicado preguntas.</div>";
}

foreach ($preguntas as $pregunta) {
    echo "<div class='pregunta'>";
    echo "<div class='contadores'>";
    echo "<span><strong>" . $pregunta['likes'] . "</strong> likes</span>";
    echo "<span><strong>" . $pregunta['num_respuestas'] . "</strong> respuestas</span>";
    echo "</div>";
    echo "<div class='cuerpo'>";
    echo "<a class='titulo' href='../preguntas/ver_pregunta.php?id=" . $pregunta['id'] . "'>" . Limpiar($pregunta['titulo']) . "</a>";
    echo "<span class='info'>Publicada el " . FormatoFecha($pregunta['fecha']) . "</span>";
    echo "</div>";
    echo "</div>";
}

include_once('../includes/pie.php');
