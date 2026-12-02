<?php
// este archivo recibe el formulario de editar_pregunta.php y guarda los cambios
// no pinta nada en pantalla, solo valida, guarda y redirige

// comprobamos que el usuario ha iniciado sesion (y nos trae $conn y las funciones)
include_once('../includes/comprobar_sesion.php');

// si no venimos del boton "actualizar" (por ejemplo escribiendo la url a mano) volvemos a mis preguntas
if (!filter_has_var(INPUT_POST, 'actualizar')) {
    header('Location: ./mis_preguntas.php');
    exit();
}

// recogemos los datos que llegan del formulario por POST
$idPregunta = $_POST['id_pregunta']; // id oculto de la pregunta
$titulo = trim($_POST['titulo']); // trim quita los espacios de los lados
$descripcion = trim($_POST['descripcion']);

// volvemos a comprobar que la pregunta es suya
// porque el id oculto del formulario se puede cambiar desde el navegador (inspeccionar)
$stmt = $conn->prepare("SELECT id FROM tbl_preguntas WHERE id = :id AND id_usuario = :yo");
$stmt->bindParam(':id', $idPregunta);
$stmt->bindParam(':yo', $_SESSION['id_usuario']);
$stmt->execute();

// rowCount dice cuantas filas ha encontrado: si es 0 la pregunta no es suya o no existe
if ($stmt->rowCount() == 0) {
    header('Location: ./mis_preguntas.php?noPermitido=true');
    exit();
}

// aqui vamos guardando los errores que encontremos
$errores = array();

// validamos el titulo: que no este vacio y que no pase de 150 caracteres
if (ValidaCampoVacio($titulo)) { // funcion de funciones.php
    $errores[] = "tituloVacio=true"; // [] añade al final del array
} else if (mb_strlen($titulo) > 150) { // mb_strlen cuenta bien las tildes y la ñ
    $errores[] = "tituloMal=true";
}

// validamos la descripcion: que no este vacia
if (ValidaCampoVacio($descripcion)) {
    $errores[] = "descripcionVacia=true";
}

// si hay errores volvemos al formulario de editar y los enseñamos
// implode junta los errores con & para la url (tituloVacio=true&descripcionVacia=true)
if (count($errores) > 0) {
    header("Location: ./editar_pregunta.php?id=" . $idPregunta . "&" . implode("&", $errores));
    exit();
}

// si todo esta bien hacemos el UPDATE con consulta preparada (evita inyeccion SQL)
// el AND id_usuario = :yo es otra seguridad mas para que solo se cambie si es suya
$sql = "UPDATE tbl_preguntas SET titulo = :titulo, descripcion = :descripcion WHERE id = :id AND id_usuario = :yo";
$stmt = $conn->prepare($sql);
$stmt->bindParam(':titulo', $titulo); // nuevo titulo
$stmt->bindParam(':descripcion', $descripcion); // nueva descripcion
$stmt->bindParam(':id', $idPregunta); // que pregunta
$stmt->bindParam(':yo', $_SESSION['id_usuario']); // de que usuario
$stmt->execute(); // guardamos los cambios

// subimos los archivos nuevos si ha elegido alguno (funcion de funciones.php)
// como es una pregunta y no una respuesta, el id de respuesta va a null
$sinRespuesta = null;
SubirAdjuntos($conn, 'adjuntos', $idPregunta, $sinRespuesta);

// volvemos a mis preguntas con el mensaje de que se ha actualizado
header('Location: ./mis_preguntas.php?editada=true');
exit();
