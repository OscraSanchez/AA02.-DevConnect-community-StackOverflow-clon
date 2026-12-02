<?php

// Valida y guarda una respuesta (viene del formulario de ver_pregunta.php)
include_once('../includes/comprobar_sesion.php');

// Si no se viene del formulario, se vuelve al listado
if (!filter_has_var(INPUT_POST, 'responder')) {
    header('Location: ./preguntas.php');
    exit();
}

// Se recogen los datos del formulario
$idPregunta = $_POST['id_pregunta'];
$texto = trim($_POST['texto']);

// La pregunta tiene que existir (por si alguien cambia el id oculto)
$stmt = $conn->prepare("SELECT id FROM tbl_preguntas WHERE id = :id");
$stmt->bindParam(':id', $idPregunta);
$stmt->execute();
if ($stmt->rowCount() == 0) {
    header('Location: ./preguntas.php');
    exit();
}

// VALIDACIÓN: no vacía y máximo 500 caracteres
if (ValidaCampoVacio($texto)) {
    header('Location: ./ver_pregunta.php?id=' . $idPregunta . '&respuestaVacia=true');
    exit();
}
if (mb_strlen($texto) > 500) {
    header('Location: ./ver_pregunta.php?id=' . $idPregunta . '&respuestaLarga=true');
    exit();
}

// Se guarda la respuesta y sus adjuntos en una transacción
// (si algo falla, rollBack deshace todo)
try {
    $conn->beginTransaction();

    $sql = "INSERT INTO tbl_respuestas (id_pregunta, id_usuario, texto) VALUES (:idpregunta, :idusuario, :texto)";
    $stmt = $conn->prepare($sql);
    $stmt->bindParam(':idpregunta', $idPregunta);
    $stmt->bindParam(':idusuario', $_SESSION['id_usuario']);
    $stmt->bindParam(':texto', $texto);
    $stmt->execute();

    // id de la respuesta que se acaba de crear, para enlazar los adjuntos
    $idRespuesta = $conn->lastInsertId();

    // Adjuntos de la respuesta (no son de una pregunta -> null)
    SubirAdjuntos($conn, 'adjuntos', null, $idRespuesta);

    $conn->commit(); // confirma los cambios

    // volvemos a la pregunta para ver la respuesta
    header('Location: ./ver_pregunta.php?id=' . $idPregunta);
    exit();

} catch (PDOException $e) {
    $conn->rollBack();
    echo "Error al guardar la respuesta: " . $e->getMessage();
    die();
}
