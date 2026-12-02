<?php

// Guarda un mensaje del chat y vuelve a la conversación
include_once('../includes/comprobar_sesion.php');

// Si no se viene del formulario, se vuelve a amigos
if (!filter_has_var(INPUT_POST, 'enviar')) {
    header('Location: ./amigos.php');
    exit();
}

// Se recogen los datos del formulario
$idAmigo = $_POST['id_amigo'];
$texto = trim($_POST['texto']);

// Solo se puede escribir a amigos
if (!SonAmigos($conn, $_SESSION['id_usuario'], $idAmigo)) {
    header('Location: ./amigos.php');
    exit();
}

// VALIDACIÓN: mensaje no vacío (el máximo de 500 lo recorta la BBDD/el formulario)
if (ValidaCampoVacio($texto) || mb_strlen($texto) > 500) {
    header('Location: ./chat.php?id=' . $idAmigo . '&mensajeVacio=true');
    exit();
}

// Se guarda el mensaje en la base de datos
$stmt = $conn->prepare("INSERT INTO tbl_mensajes (id_emisor, id_receptor, texto) VALUES (:emisor, :receptor, :texto)");
$stmt->bindParam(':emisor', $_SESSION['id_usuario']);
$stmt->bindParam(':receptor', $idAmigo);
$stmt->bindParam(':texto', $texto);
$stmt->execute();

// Volvemos al chat para ver el mensaje enviado
header('Location: ./chat.php?id=' . $idAmigo);
exit();
