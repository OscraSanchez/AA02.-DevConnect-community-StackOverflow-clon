<?php

// Funciones que se usan en varias páginas de la web

// Devuelve TRUE si el campo está vacío (o solo tiene espacios)
function ValidaCampoVacio($campo) {
    if (trim($campo) == "") {
        return true;
    } else {
        return false;
    }
}

// Se usa SIEMPRE que se muestra en pantalla un texto escrito por un usuario.
// htmlspecialchars cambia < > " ' por su código HTML, así nadie puede meter código en la página
function Limpiar($texto) {
    return htmlspecialchars($texto, ENT_QUOTES, 'UTF-8');
}

// Pone la fecha de la BBDD (2025-01-31 18:30:00) con formato 31/01/2025 18:30
function FormatoFecha($fecha) {
    return date('d/m/Y H:i', strtotime($fecha));
}

// Devuelve TRUE si los dos usuarios son amigos (amistad aceptada en cualquiera de los dos sentidos)
function SonAmigos($conn, $usuarioA, $usuarioB) {
    $sql = "SELECT id FROM tbl_amistades
            WHERE estado = 'aceptada'
            AND ((id_solicitante = :a1 AND id_destinatario = :b1) OR (id_solicitante = :b2 AND id_destinatario = :a2))";
    $stmt = $conn->prepare($sql);
    $stmt->bindParam(':a1', $usuarioA);
    $stmt->bindParam(':b1', $usuarioB);
    $stmt->bindParam(':a2', $usuarioA);
    $stmt->bindParam(':b2', $usuarioB);
    $stmt->execute();

    if ($stmt->rowCount() > 0) {
        return true;
    } else {
        return false;
    }
}

// Sube los archivos adjuntos (puede haber varios) y los guarda en la tabla tbl_adjuntos.
function SubirAdjuntos($conn, $campo, $idPregunta, $idRespuesta) {

    // Solo se permiten estas extensiones (así no se puede subir un .php)
    $permitidas = array('jpg', 'jpeg', 'png', 'gif', 'pdf', 'txt', 'zip');

    // Si no ha llegado ningún archivo no hacemos nada
    if (!isset($_FILES[$campo])) {
        return;
    }

    // como el input tiene "multiple", $_FILES trae un array con todos los archivos
    $total = count($_FILES[$campo]['name']);

    for ($i = 0; $i < $total; $i++) {

        // Si el archivo no se ha subido bien (o no se ha elegido ninguno), pasamos al siguiente
        if ($_FILES[$campo]['error'][$i] != UPLOAD_ERR_OK) {
            continue;
        }

        $nombreOriginal = basename($_FILES[$campo]['name'][$i]);
        $extension = strtolower(pathinfo($nombreOriginal, PATHINFO_EXTENSION));

        // Extensión no permitida o archivo de más de 2 MB: se ignora
        if (!in_array($extension, $permitidas) || $_FILES[$campo]['size'][$i] > 2097152) {
            continue;
        }

        // Se le da un nombre único para que dos archivos con el mismo nombre no se pisen
        $nombreArchivo = uniqid() . "." . $extension;
        // se mueve el archivo de la carpeta temporal a uploads
        move_uploaded_file($_FILES[$campo]['tmp_name'][$i], "../uploads/" . $nombreArchivo);

        // y se guarda en la base de datos a qué pregunta o respuesta pertenece

        $sql = "INSERT INTO tbl_adjuntos (id_pregunta, id_respuesta, nombre_original, nombre_archivo) VALUES (:idpregunta, :idrespuesta, :original, :archivo)";
        $stmt = $conn->prepare($sql);
        $stmt->bindParam(':idpregunta', $idPregunta);
        $stmt->bindParam(':idrespuesta', $idRespuesta);
        $stmt->bindParam(':original', $nombreOriginal);
        $stmt->bindParam(':archivo', $nombreArchivo);
        $stmt->execute();
    }
}

// Muestra la lista de adjuntos de una pregunta o de una respuesta
function MostrarAdjuntos($conn, $tipo, $id) {

    if ($tipo == "pregunta") {
        $sql = "SELECT * FROM tbl_adjuntos WHERE id_pregunta = :id";
    } else {
        $sql = "SELECT * FROM tbl_adjuntos WHERE id_respuesta = :id";
    }
    $stmt = $conn->prepare($sql);
    $stmt->bindParam(':id', $id);
    $stmt->execute();
    $adjuntos = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // si tiene adjuntos los pintamos dentro de un div
    if (count($adjuntos) > 0) {
        echo "<div class='adjuntos'>";
        foreach ($adjuntos as $adjunto) {
            $ruta = "../uploads/" . Limpiar($adjunto['nombre_archivo']);
            $extension = strtolower(pathinfo($adjunto['nombre_archivo'], PATHINFO_EXTENSION));

            // si es una imagen se enseña la foto, si no, un enlace para abrir el archivo
            if (in_array($extension, array('jpg', 'jpeg', 'png', 'gif'))) {
                echo "<a href='" . $ruta . "' target='_blank'><img class='imagen-adjunta' src='" . $ruta . "' alt='" . Limpiar($adjunto['nombre_original']) . "'></a> ";
            } else {
                echo "<a class='archivo-adjunto' href='" . $ruta . "' target='_blank'>" . Limpiar($adjunto['nombre_original']) . "</a> ";
            }
        }
        echo "</div>";
    }
}

// Devuelve la primera letra del nombre en mayúscula (se usa para el avatar)
function Inicial($nombre) {
    return Limpiar(mb_strtoupper(mb_substr($nombre, 0, 1)));
}
