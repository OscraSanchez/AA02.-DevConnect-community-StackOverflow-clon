<?php

// Aquí se valida y se guarda el formulario de EDITAR PREGUNTA (editar_pregunta.php).
// El botón del form tiene name="actualizar"

include_once('../includes/comprobar_sesion.php');

// Si no se viene del formulario, se vuelve a "Mis preguntas"
if (!filter_has_var(INPUT_POST, 'actualizar')) {
    header('Location: ./mis_preguntas.php');
    exit();
}

// Se reciben los datos (trim quita los espacios del principio y del final)
$idPregunta = $_POST['id_pregunta'];
$titulo = trim($_POST['titulo']);
$descripcion = trim($_POST['descripcion']);

// Antes de nada se comprueba que la pregunta existe y es del usuario de la sesión
$stmt = $conn->prepare("SELECT id FROM tbl_preguntas WHERE id = :id AND id_usuario = :yo");
$stmt->bindParam(':id', $idPregunta);
$stmt->bindParam(':yo', $_SESSION['id_usuario']);
$stmt->execute();

if ($stmt->rowCount() == 0) {
    header('Location: ./mis_preguntas.php?noPermitido=true');
    exit();
}

// Array donde se van guardando los errores encontrados
$errores = array();

// TÍTULO (vacío o demasiado largo)
if (ValidaCampoVacio($titulo)) {
    $errores[] = "tituloVacio=true";
} else if (mb_strlen($titulo) > 150) {
    $errores[] = "tituloMal=true";
}

// DESCRIPCIÓN
if (ValidaCampoVacio($descripcion)) {
    $errores[] = "descripcionVacia=true";
}

// SI HAY ERRORES: se vuelve a la página de edición de esa pregunta
if (count($errores) > 0) {
    header("Location: ./editar_pregunta.php?id=" . $idPregunta . "&" . implode("&", $errores));
    exit();
}

// SI NO HAY ERRORES: se actualiza la pregunta (consulta preparada contra inyección SQL)
$sql = "UPDATE tbl_preguntas SET titulo = :titulo, descripcion = :descripcion WHERE id = :id AND id_usuario = :yo";
$stmt = $conn->prepare($sql);
$stmt->bindParam(':titulo', $titulo);
$stmt->bindParam(':descripcion', $descripcion);
$stmt->bindParam(':id', $idPregunta);
$stmt->bindParam(':yo', $_SESSION['id_usuario']);
$stmt->execute();

// Se suben los archivos nuevos (si hay). Es una pregunta, así que id_respuesta va a NULL
$sinRespuesta = null;
SubirAdjuntos($conn, 'adjuntos', $idPregunta, $sinRespuesta);

header('Location: ./mis_preguntas.php?editada=true');
exit();
