<?php
// este archivo recibe el formulario de editar_pregunta.php y guarda los cambios

// comprobamos que el usuario ha iniciado sesion
include_once('../includes/comprobar_sesion.php');

// si no venimos del boton "actualizar" volvemos a mis preguntas
if (!filter_has_var(INPUT_POST, 'actualizar')) {
    header('Location: ./mis_preguntas.php');
    exit();
}

// recogemos los datos del formulario (trim quita los espacios de los lados)
$idPregunta = $_POST['id_pregunta'];
$titulo = trim($_POST['titulo']);
$descripcion = trim($_POST['descripcion']);

// volvemos a comprobar que la pregunta es suya
// porque el id oculto del formulario se puede cambiar desde el navegador
$stmt = $conn->prepare("SELECT id FROM tbl_preguntas WHERE id = :id AND id_usuario = :yo");
$stmt->bindParam(':id', $idPregunta);
$stmt->bindParam(':yo', $_SESSION['id_usuario']);
$stmt->execute();

if ($stmt->rowCount() == 0) {
    header('Location: ./mis_preguntas.php?noPermitido=true');
    exit();
}

// aqui vamos guardando los errores
$errores = array();

// validamos el titulo: que no este vacio y que no pase de 150
if (ValidaCampoVacio($titulo)) {
    $errores[] = "tituloVacio=true";
} else if (mb_strlen($titulo) > 150) {
    $errores[] = "tituloMal=true";
}

// validamos la descripcion: que no este vacia
if (ValidaCampoVacio($descripcion)) {
    $errores[] = "descripcionVacia=true";
}

// si hay errores volvemos al formulario y los enseñamos
if (count($errores) > 0) {
    header("Location: ./editar_pregunta.php?id=" . $idPregunta . "&" . implode("&", $errores));
    exit();
}

// si todo esta bien hacemos el UPDATE con consulta preparada (evita inyeccion SQL)
$sql = "UPDATE tbl_preguntas SET titulo = :titulo, descripcion = :descripcion WHERE id = :id AND id_usuario = :yo";
$stmt = $conn->prepare($sql);
$stmt->bindParam(':titulo', $titulo);
$stmt->bindParam(':descripcion', $descripcion);
$stmt->bindParam(':id', $idPregunta);
$stmt->bindParam(':yo', $_SESSION['id_usuario']);
$stmt->execute();

// subimos los archivos nuevos si hay
// como es una pregunta y no una respuesta, el id de respuesta va a null
$sinRespuesta = null;
SubirAdjuntos($conn, 'adjuntos', $idPregunta, $sinRespuesta);

// volvemos a mis preguntas con mensaje de ok
header('Location: ./mis_preguntas.php?editada=true');
exit();
