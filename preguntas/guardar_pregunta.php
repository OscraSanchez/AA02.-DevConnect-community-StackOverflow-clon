<?php

// Valida y guarda una pregunta nueva (viene de nueva_pregunta.php)
include_once('../includes/comprobar_sesion.php');

// Solo se entra aquí desde el formulario de nueva_pregunta.php
if (!filter_has_var(INPUT_POST, 'publicar')) {
    header('Location: ./nueva_pregunta.php');
    exit();
}

// Se recogen los datos del formulario
$titulo = trim($_POST['titulo']);
$descripcion = trim($_POST['descripcion']);

// VALIDACIÓN: los errores se van guardando en un array
$errores = array();

if (ValidaCampoVacio($titulo)) {
    $errores[] = "tituloVacio=true";
} else if (mb_strlen($titulo) > 150) {
    $errores[] = "tituloMal=true";
}

if (ValidaCampoVacio($descripcion)) {
    $errores[] = "descripcionVacia=true";
}

// si hay errores se vuelve al formulario con los errores y lo que había escrito
if (count($errores) > 0) {
    $datos = array('titulo' => $titulo, 'descripcion' => $descripcion);
    header("Location: ./nueva_pregunta.php?" . implode("&", $errores) . "&" . http_build_query($datos));
    exit();
}

// SIN ERRORES: se guarda la pregunta y sus adjuntos en una transacción
// (si algo falla, rollBack deshace todo y no se queda nada a medias)
try {
    $conn->beginTransaction();

    $sql = "INSERT INTO tbl_preguntas (id_usuario, titulo, descripcion) VALUES (:idusuario, :titulo, :descripcion)";
    $stmt = $conn->prepare($sql);
    $stmt->bindParam(':idusuario', $_SESSION['id_usuario']);
    $stmt->bindParam(':titulo', $titulo);
    $stmt->bindParam(':descripcion', $descripcion);
    $stmt->execute();

    // id de la pregunta que se acaba de crear
    $idPregunta = $conn->lastInsertId();

    // Adjuntos de la pregunta (no son de ninguna respuesta -> null)
    SubirAdjuntos($conn, 'adjuntos', $idPregunta, null);

    // commit confirma los cambios en la base de datos
    $conn->commit();

    // vamos a ver la pregunta publicada
    header('Location: ./ver_pregunta.php?id=' . $idPregunta);
    exit();

} catch (PDOException $e) {
    $conn->rollBack();
    echo "Error al guardar la pregunta: " . $e->getMessage();
    die();
}
