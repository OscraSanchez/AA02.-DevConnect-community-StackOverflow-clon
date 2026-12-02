<?php

// Envía una solicitud de amistad a otro usuario
include_once('../includes/comprobar_sesion.php');

// Si no llega a quién va la solicitud, se vuelve a amigos
if (!filter_has_var(INPUT_POST, 'id_destinatario')) {
    header('Location: ./amigos.php');
    exit();
}

$idDestinatario = $_POST['id_destinatario'];

// No se puede enviar una solicitud a uno mismo
if ($idDestinatario == $_SESSION['id_usuario']) {
    header('Location: ./amigos.php');
    exit();
}

// el try/catch es por si falla la base de datos (por ejemplo si el usuario no existe)
try {
    // Se comprueba que no exista ya una solicitud o amistad entre los dos (en cualquier sentido)
    $sql = "SELECT id FROM tbl_amistades
            WHERE (id_solicitante = :yo1 AND id_destinatario = :otro1)
            OR (id_solicitante = :otro2 AND id_destinatario = :yo2)";
    $stmt = $conn->prepare($sql);
    $stmt->bindParam(':yo1', $_SESSION['id_usuario']);
    $stmt->bindParam(':otro1', $idDestinatario);
    $stmt->bindParam(':otro2', $idDestinatario);
    $stmt->bindParam(':yo2', $_SESSION['id_usuario']);
    $stmt->execute();

    // si no hay nada entre los dos, se crea la solicitud (el estado por defecto es 'pendiente')
    if ($stmt->rowCount() == 0) {
        $stmt = $conn->prepare("INSERT INTO tbl_amistades (id_solicitante, id_destinatario) VALUES (:yo, :otro)");
        $stmt->bindParam(':yo', $_SESSION['id_usuario']);
        $stmt->bindParam(':otro', $idDestinatario);
        $stmt->execute();
    }

    header('Location: ./amigos.php?solicitud=enviada');
    exit();

} catch (PDOException $e) {
    // Si el usuario no existe, la clave foránea falla
    header('Location: ./amigos.php');
    exit();
}
