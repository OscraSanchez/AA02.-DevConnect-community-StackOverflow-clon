<?php

// Acepta o rechaza una solicitud de amistad (los botones están en amigos.php)
include_once('../includes/comprobar_sesion.php');

// Si no se viene del formulario, se vuelve a amigos
if (!filter_has_var(INPUT_POST, 'accion')) {
    header('Location: ./amigos.php');
    exit();
}

// id de la solicitud y lo que se ha pulsado ("aceptar" o "rechazar")
$idAmistad = $_POST['id_amistad'];
$accion = $_POST['accion'];

// Aceptar cambia el estado a 'aceptada' y rechazar borra la solicitud.
// El "AND id_destinatario = yo" asegura que solo puede responder quien RECIBIÓ la solicitud
if ($accion == "aceptar") {
    $sql = "UPDATE tbl_amistades SET estado = 'aceptada' WHERE id = :id AND id_destinatario = :yo AND estado = 'pendiente'";
} else {
    $sql = "DELETE FROM tbl_amistades WHERE id = :id AND id_destinatario = :yo AND estado = 'pendiente'";
}

$stmt = $conn->prepare($sql);
$stmt->bindParam(':id', $idAmistad);
$stmt->bindParam(':yo', $_SESSION['id_usuario']);
$stmt->execute();

// volvemos a la página de amigos
header('Location: ./amigos.php');
exit();
