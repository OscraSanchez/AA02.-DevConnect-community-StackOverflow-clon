<?php
include_once('../includes/comprobar_sesion.php');

// ID de la pregunta que llega por GET (si no llega, 0)
$idPregunta = isset($_GET['id']) ? $_GET['id'] : 0;

// Se recupera la pregunta con su autor y su número de likes
$sql = "SELECT p.*, u.nombre_real,
        (SELECT COUNT(*) FROM tbl_likes_preguntas WHERE id_pregunta = p.id) AS likes,
        (SELECT COUNT(*) FROM tbl_likes_preguntas WHERE id_pregunta = p.id AND id_usuario = :yo) AS yo_like
        FROM tbl_preguntas p
        INNER JOIN tbl_usuarios u ON u.id = p.id_usuario
        WHERE p.id = :id";
$stmt = $conn->prepare($sql);
$stmt->bindParam(':id', $idPregunta);
$stmt->bindParam(':yo', $_SESSION['id_usuario']);
$stmt->execute();
$pregunta = $stmt->fetch(PDO::FETCH_ASSOC);

// Si la pregunta no existe, volvemos al listado (se hace antes de pintar nada en pantalla)
if (!$pregunta) {
    header('Location: ./preguntas.php');
    exit();
}

// Se recuperan las respuestas, de la más reciente a la más antigua
$sqlRespuestas = "SELECT r.*, u.nombre_real,
                  (SELECT COUNT(*) FROM tbl_likes_respuestas WHERE id_respuesta = r.id) AS likes,
                  (SELECT COUNT(*) FROM tbl_likes_respuestas WHERE id_respuesta = r.id AND id_usuario = :yo) AS yo_like
                  FROM tbl_respuestas r
                  INNER JOIN tbl_usuarios u ON u.id = r.id_usuario
                  WHERE r.id_pregunta = :id
                  ORDER BY r.fecha DESC";
$stmt2 = $conn->prepare($sqlRespuestas);
$stmt2->bindParam(':id', $idPregunta);
$stmt2->bindParam(':yo', $_SESSION['id_usuario']);
$stmt2->execute();
$respuestas = $stmt2->fetchAll(PDO::FETCH_ASSOC);

include_once('../includes/cabecera.php');
?>