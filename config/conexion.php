<?php

// Datos para conectarse a la base de datos
$servername = "localhost:3306"; // Nombre del servidor
$dbusername = "root"; // Nombre de usuario
$dbpassword = ""; // Contraseña
$dbname = "db_devconnect"; // Nombre de la base de datos

// PDO: ESTABLECER CONEXIÓN CONTROLANDO ERRORES
// En el bloque "try" ponemos el código que puede generar la excepción
// En el bloque "catch" se maneja la excepción. $e contiene el mensaje de error.
try {
    // Se crea una instancia de la clase PDO para establecer la conexión
    // charset=utf8mb4 para que las tildes y la ñ se guarden bien
    $conn = new PDO("mysql:host=$servername;dbname=$dbname;charset=utf8mb4", $dbusername, $dbpassword);

    // Se establece el modo de errores de PDO para lanzar excepciones en lugar de advertencias
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

} catch (PDOException $e) {

    // Se captura la excepción y se muestra el mensaje de error
    echo "Error en la conexión a la base de datos: " . $e->getMessage();
    die();
}
