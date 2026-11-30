<?php
include_once('../includes/comprobar_sesion.php');
include_once('../includes/cabecera.php');

// Textos de los dos buscadores de esta página (vacíos si no se ha buscado)
$usuario = isset($_GET['usuario']) ? trim($_GET['usuario']) : "";
$amigo = isset($_GET['amigo']) ? trim($_GET['amigo']) : "";

// ---------------- 1) BUSCAR USUARIOS DE LA WEB PARA AGREGAR ----------------
$usuarios = array();
if ($usuario != "") {
    $buscarUsuario = "%" . $usuario . "%";

    // La subconsulta "estado" dice si ya hay una solicitud o amistad con ese usuario (si no hay nada, es NULL)
    $sql = "SELECT u.id, u.username, u.nombre_real,
            (SELECT estado FROM tbl_amistades
             WHERE (id_solicitante = :yo1 AND id_destinatario = u.id)
             OR (id_solicitante = u.id AND id_destinatario = :yo2) LIMIT 1) AS estado
            FROM tbl_usuarios u
            WHERE u.id <> :yo3 AND (u.username LIKE :buscar1 OR u.nombre_real LIKE :buscar2)
            ORDER BY u.nombre_real LIMIT 20";
    $stmt = $conn->prepare($sql);
    $stmt->bindParam(':yo1', $_SESSION['id_usuario']);
    $stmt->bindParam(':yo2', $_SESSION['id_usuario']);
    $stmt->bindParam(':yo3', $_SESSION['id_usuario']);
    $stmt->bindParam(':buscar1', $buscarUsuario);
    $stmt->bindParam(':buscar2', $buscarUsuario);
    $stmt->execute();
    $usuarios = $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// ---------------- 2) SOLICITUDES RECIBIDAS PENDIENTES ----------------
$sql = "SELECT a.id, u.nombre_real, u.username
        FROM tbl_amistades a
        INNER JOIN tbl_usuarios u ON u.id = a.id_solicitante
        WHERE a.id_destinatario = :yo AND a.estado = 'pendiente'";
$stmt = $conn->prepare($sql);
$stmt->bindParam(':yo', $_SESSION['id_usuario']);
$stmt->execute();
$solicitudes = $stmt->fetchAll(PDO::FETCH_ASSOC);

// ---------------- 3) MIS AMIGOS (con filtro opcional) ----------------
// El IF coge al "otro" usuario, sea quien sea el que envió la solicitud.
$buscarAmigo = "%" . $amigo . "%";
$sql = "SELECT u.id, u.nombre_real, u.username
        FROM tbl_amistades a
        INNER JOIN tbl_usuarios u ON u.id = IF(a.id_solicitante = :yo1, a.id_destinatario, a.id_solicitante)
        WHERE a.estado = 'aceptada'
        AND (a.id_solicitante = :yo2 OR a.id_destinatario = :yo3)
        AND (u.nombre_real LIKE :buscar1 OR u.username LIKE :buscar2)
        ORDER BY u.nombre_real";
$stmt = $conn->prepare($sql);
$stmt->bindParam(':yo1', $_SESSION['id_usuario']);
$stmt->bindParam(':yo2', $_SESSION['id_usuario']);
$stmt->bindParam(':yo3', $_SESSION['id_usuario']);
$stmt->bindParam(':buscar1', $buscarAmigo);
$stmt->bindParam(':buscar2', $buscarAmigo);
$stmt->execute();
$amigos = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<h1>Amigos</h1>

<?php if (isset($_GET['solicitud'])) {echo "<p class='ok'>Solicitud de amistad enviada.</p>"; } ?>

<!-- ------------------ BUSCAR USUARIOS PARA AGREGAR ------------------ -->
<h2>Agregar amigos</h2>
<form action="./amigos.php" method="get" class="buscador">
    <input type="text" name="usuario" maxlength="60" placeholder="Buscar usuarios de la web (username o nombre real)..." value="<?php echo Limpiar($usuario); ?>">
    <input type="submit" value="Buscar usuario">
</form>

<?php
if ($usuario != "") {
    if (count($usuarios) == 0) {
        echo "<div class='vacio'>No se ha encontrado ningún usuario.</div>";
    }

    foreach ($usuarios as $fila) {
        echo "<div class='pregunta'>";
        echo "<div class='cuerpo persona'><span class='avatar'>" . Inicial($fila['nombre_real']) . "</span>";
        echo "<div><a href='./perfil.php?id=" . $fila['id'] . "'>" . Limpiar($fila['nombre_real']) . "</a><br><span class='info'>@" . Limpiar($fila['username']) . "</span></div></div>";
        echo "<div class='acciones'>";

        // Según el estado se muestra un botón o un texto
        if ($fila['estado'] == null) {
            echo "<form action='./solicitar_amistad.php' method='post' class='en-linea'>";
            echo "<input type='hidden' name='id_destinatario' value='" . $fila['id'] . "'>";
            echo "<input type='submit' value='Agregar'>";
            echo "</form>";
        } else if ($fila['estado'] == 'pendiente') {
            echo "<span class='etiqueta'>Solicitud pendiente</span>";
        } else {
            echo "<span class='etiqueta verde'>Ya sois amigos</span>";
        }

        echo "</div>";
        echo "</div>";
    }
}
?>

<!-- ------------------ SOLICITUDES RECIBIDAS ------------------ -->
<h2>Solicitudes recibidas</h2>
<?php
if (count($solicitudes) == 0) {
    echo "<div class='vacio'>No tienes solicitudes pendientes.</div>";
}

foreach ($solicitudes as $solicitud) {
    echo "<div class='pregunta'>";
    echo "<div class='cuerpo persona'><span class='avatar'>" . Inicial($solicitud['nombre_real']) . "</span>";
    echo "<div>" . Limpiar($solicitud['nombre_real']) . "<br><span class='info'>@" . Limpiar($solicitud['username']) . "</span></div></div>";
    echo "<div class='acciones'>";

    echo "<form action='./responder_amistad.php' method='post' class='en-linea'>";
    echo "<input type='hidden' name='id_amistad' value='" . $solicitud['id'] . "'>";
    echo "<input type='hidden' name='accion' value='aceptar'>";
    echo "<input type='submit' value='Aceptar'>";
    echo "</form> ";

    echo "<form action='./responder_amistad.php' method='post' class='en-linea'>";
    echo "<input type='hidden' name='id_amistad' value='" . $solicitud['id'] . "'>";
    echo "<input type='hidden' name='accion' value='rechazar'>";
    echo "<input type='submit' value='Rechazar' class='peligro'>";
    echo "</form>";

    echo "</div>";
    echo "</div>";
}
?>

<!-- ------------------ MIS AMIGOS ------------------ -->
<h2>Mis amigos</h2>
<form action="./amigos.php" method="get" class="buscador">
    <input type="text" name="amigo" maxlength="60" placeholder="Buscar entre mis amigos..." value="<?php echo Limpiar($amigo); ?>">
    <input type="submit" value="Filtrar">
</form>

<?php
if (count($amigos) == 0) {
    if ($amigo != "") {
        echo "<div class='vacio'>Ningún amigo coincide con la búsqueda.</div>";
    } else {
        echo "<div class='vacio'>Todavía no tienes amigos. Busca usuarios arriba y envíales una solicitud.</div>";
    }
}

foreach ($amigos as $fila) {
    echo "<div class='pregunta'>";
    echo "<div class='cuerpo persona'><span class='avatar'>" . Inicial($fila['nombre_real']) . "</span>";
    echo "<div><a href='./perfil.php?id=" . $fila['id'] . "'>" . Limpiar($fila['nombre_real']) . "</a><br><span class='info'>@" . Limpiar($fila['username']) . "</span></div></div>";
    echo "<div class='acciones'><a class='boton' href='./chat.php?id=" . $fila['id'] . "'>Chat</a></div>";
    echo "</div>";
}

include_once('../includes/pie.php');
