<?php

// Elimina una pregunta (solo si es del usuario conectado) con sus respuestas y archivos
include_once('../includes/comprobar_sesion.php');

// Si no llega el id de la pregunta, se vuelve a mis preguntas
if (!filter_has_var(INPUT_POST, 'id')) {
    header('Location: ./mis_preguntas.php');
    exit();
}

// id de la pregunta que se quiere borrar
$id = $_POST['id'];

try {
    // 1) Se comprueba que la pregunta es del usuario con sesión iniciada
    $stmt = $conn->prepare("SELECT id FROM tbl_preguntas WHERE id = :id AND id_usuario = :idusuario");
    $stmt->bindParam(':id', $id);
    $stmt->bindParam(':idusuario', $_SESSION['id_usuario']);
    $stmt->execute();

    if ($stmt->rowCount() == 0) {
        header('Location: ./mis_preguntas.php');
        exit();
    }

    // 2) Se buscan los archivos adjuntos (de la pregunta y de sus respuestas) para borrarlos de la carpeta uploads
    $sql = "SELECT nombre_archivo FROM tbl_adjuntos
            WHERE id_pregunta = :id1
            OR id_respuesta IN (SELECT id FROM tbl_respuestas WHERE id_pregunta = :id2)";
    $stmt = $conn->prepare($sql);
    $stmt->bindParam(':id1', $id);
    $stmt->bindParam(':id2', $id);
    $stmt->execute();
    $adjuntos = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // unlink borra el archivo de la carpeta
    foreach ($adjuntos as $adjunto) {
        unlink("../uploads/" . $adjunto['nombre_archivo']);
    }

    // 3) Se borra la pregunta. Gracias al ON DELETE CASCADE de la BBDD se borran también
    // sus respuestas, likes y registros de adjuntos.
    $stmt = $conn->prepare("DELETE FROM tbl_preguntas WHERE id = :id AND id_usuario = :idusuario");
    $stmt->bindParam(':id', $id);
    $stmt->bindParam(':idusuario', $_SESSION['id_usuario']);
    $stmt->execute();

    // volvemos a mis preguntas con el mensaje de eliminada
    header('Location: ./mis_preguntas.php?eliminada=true');
    exit();

} catch (PDOException $e) {
    echo "Error al eliminar la pregunta: " . $e->getMessage();
    die();
}
