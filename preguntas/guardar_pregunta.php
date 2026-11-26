<?php

include_once('../includes/comprobar_sesion.php');

// Solo se entra aquí desde el formulario de nueva_pregunta.php
if (!filter_has_var(INPUT_POST, 'publicar')) {
    header('Location: ./nueva_pregunta.php');
    exit();
}

$titulo = trim($_POST['titulo']);
$descripcion = trim($_POST['descripcion']);

// VALIDACIÓN
$errores = array();

if (ValidaCampoVacio($titulo)) {
    $errores[] = "tituloVacio=true";
} else if (mb_strlen($titulo) > 150) {
    $errores[] = "tituloMal=true";
}

if (ValidaCampoVacio($descripcion)) {
    $errores[] = "descripcionVacia=true";
}

if (count($errores) > 0) {
    $datos = array('titulo' => $titulo, 'descripcion' => $descripcion);
    header("Location: ./nueva_pregunta.php?" . implode("&", $errores) . "&" . http_build_query($datos));
    exit();
}

// SIN ERRORES: se guarda la pregunta y sus adjuntos en una transacción
try {
    $conn->beginTransaction();

    $sql = "INSERT INTO tbl_preguntas (id_usuario, titulo, descripcion) VALUES (:idusuario, :titulo, :descripcion)";
    $stmt = $conn->prepare($sql);
    $stmt->bindParam(':idusuario', $_SESSION['id_usuario']);
    $stmt->bindParam(':titulo', $titulo);
    $stmt->bindParam(':descripcion', $descripcion);
    $stmt->execute();

    $idPregunta = $conn->lastInsertId();

    // Adjuntos de la pregunta (no son de ninguna respuesta -> null)
    SubirAdjuntos($conn, 'adjuntos', $idPregunta, null);

    $conn->commit();

    header('Location: ./ver_pregunta.php?id=' . $idPregunta);
    exit();

} catch (PDOException $e) {
    $conn->rollBack();
    echo "Error al guardar la pregunta: " . $e->getMessage();
    die();
}
