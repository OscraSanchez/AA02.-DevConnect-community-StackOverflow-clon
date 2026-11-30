<?php

include_once('../includes/comprobar_sesion.php');

if (!filter_has_var(INPUT_POST, 'accion')) {
    header('Location: ./amigos.php');
    exit();
}

$idAmistad = $_POST['id_amistad'];
$accion = $_POST['accion'];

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

header('Location: ./amigos.php');
exit();
