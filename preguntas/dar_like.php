<?php

// Da o quita un "me gusta" a una pregunta o a una respuesta (el mismo botón hace las dos cosas)
include_once('../includes/comprobar_sesion.php');

// Llegan: tipo (pregunta o respuesta), id (de lo que se da like) e id_pregunta (para volver a la página)
if (!filter_has_var(INPUT_POST, 'tipo')) {
    header('Location: ./preguntas.php');
    exit();
}

$tipo = $_POST['tipo'];
$id = $_POST['id'];
$idPregunta = $_POST['id_pregunta'];

// Según el tipo, se usa una tabla de likes u otra
// el switch es como varios if seguidos, uno para cada valor de $tipo
switch ($tipo) {
    case "pregunta":
        $sqlComprobar = "SELECT id FROM tbl_likes_preguntas WHERE id_usuario = :idusuario AND id_pregunta = :id";
        $sqlInsertar = "INSERT INTO tbl_likes_preguntas (id_usuario, id_pregunta) VALUES (:idusuario, :id)";
        $sqlQuitar = "DELETE FROM tbl_likes_preguntas WHERE id_usuario = :idusuario AND id_pregunta = :id";
        break;

    case "respuesta":
        $sqlComprobar = "SELECT id FROM tbl_likes_respuestas WHERE id_usuario = :idusuario AND id_respuesta = :id";
        $sqlInsertar = "INSERT INTO tbl_likes_respuestas (id_usuario, id_respuesta) VALUES (:idusuario, :id)";
        $sqlQuitar = "DELETE FROM tbl_likes_respuestas WHERE id_usuario = :idusuario AND id_respuesta = :id";
        break;

    default:
        header('Location: ./preguntas.php');
        exit();
}

try {
    // 1) Se comprueba si este usuario ya había dado like
    $stmt = $conn->prepare($sqlComprobar);
    $stmt->bindParam(':idusuario', $_SESSION['id_usuario']);
    $stmt->bindParam(':id', $id);
    $stmt->execute();

    if ($stmt->rowCount() > 0) {
        // 2a) Ya lo había dado: el mismo botón lo QUITA (se borra el like)
        $stmt = $conn->prepare($sqlQuitar);
    } else {
        // 2b) No lo había dado: se guarda el like
        $stmt = $conn->prepare($sqlInsertar);
    }
    $stmt->bindParam(':idusuario', $_SESSION['id_usuario']);
    $stmt->bindParam(':id', $id);
    $stmt->execute();

    // volvemos a la pregunta donde estaba el usuario
    header('Location: ./ver_pregunta.php?id=' . $idPregunta);
    exit();

} catch (PDOException $e) {
    // Si el id no existe, la clave foránea falla y se vuelve al listado
    header('Location: ./preguntas.php');
    exit();
}
