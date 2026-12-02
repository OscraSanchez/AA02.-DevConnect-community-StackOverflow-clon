<?php

// Aquí se valida el formulario de REGISTRO (registro.php).
// El botón del form tiene name="registrar"

include_once('../config/conexion.php');
require_once('../includes/funciones.php');

// Si no se viene del formulario, se vuelve a la página de registro
if (!filter_has_var(INPUT_POST, 'registrar')) {
    header('Location: ./registro.php');
    exit();
}

// Se reciben los datos (trim quita los espacios del principio y del final)
$username = trim($_POST['username']);
$nombre = trim($_POST['nombre']);
$email = trim($_POST['email']);
$password = $_POST['password'];
$password2 = $_POST['password2'];

// Array donde se van guardando los errores encontrados
$errores = array();

// USERNAME (vacío, formato incorrecto o repetido)
if (ValidaCampoVacio($username)) {
    $errores[] = "usernameVacio=true";
// preg_match comprueba que solo tenga letras y números
} else if (!preg_match("/^[a-zA-Z0-9]+$/", $username) || strlen($username) > 30) {
    $errores[] = "usernameMal=true";
} else {
    // Se comprueba en la BBDD que no exista ya (consulta preparada)
    $stmt = $conn->prepare("SELECT id FROM tbl_usuarios WHERE username = :username");
    $stmt->bindParam(':username', $username);
    $stmt->execute();
    if ($stmt->rowCount() > 0) {
        $errores[] = "usernameRepetido=true";
    }
}

// NOMBRE REAL
if (ValidaCampoVacio($nombre)) {
    $errores[] = "nombreVacio=true";
} else if (mb_strlen($nombre) > 60) {
    $errores[] = "nombreMal=true";
}

// EMAIL (vacío, formato incorrecto o repetido)
if (ValidaCampoVacio($email)) {
    $errores[] = "emailVacio=true";
// filter_var comprueba que el email tenga un formato válido (algo@algo.com)
} else if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errores[] = "emailMal=true";
} else {
    // Se comprueba que el email no esté ya registrado
    $stmt = $conn->prepare("SELECT id FROM tbl_usuarios WHERE email = :email");
    $stmt->bindParam(':email', $email);
    $stmt->execute();
    if ($stmt->rowCount() > 0) {
        $errores[] = "emailRepetido=true";
    }
}

// CONTRASEÑA SEGURA: mínimo 8 caracteres, con al menos una letra y un número
if (ValidaCampoVacio($password)) {
    $errores[] = "passwordVacio=true";
} else if (!preg_match("/^(?=.*[A-Za-z])(?=.*[0-9]).{8,}$/", $password)) {
    $errores[] = "passwordMal=true";
} else if ($password != $password2) {
    // La contraseña es válida pero la repetición no coincide
    $errores[] = "passwordDistinta=true";
}

// SI HAY ERRORES: se vuelve al registro con los errores y los datos (NUNCA se devuelven las contraseñas)
if (count($errores) > 0) {
    // http_build_query convierte el array en texto para la url (username=...&nombre=...)
    $datos = array('username' => $username, 'nombre' => $nombre, 'email' => $email);
    header("Location: ./registro.php?" . implode("&", $errores) . "&" . http_build_query($datos));
    exit();
}

// SI NO HAY ERRORES: se guarda el usuario con la contraseña encriptada con BCRYPT
$hash = password_hash($password, PASSWORD_BCRYPT);

$sql = "INSERT INTO tbl_usuarios (username, nombre_real, email, password) VALUES (:username, :nombre, :email, :password)";
$stmt = $conn->prepare($sql);
$stmt->bindParam(':username', $username);
$stmt->bindParam(':nombre', $nombre);
$stmt->bindParam(':email', $email);
$stmt->bindParam(':password', $hash);
$stmt->execute();

// Se vuelve al login con el mensaje de registro completado
header('Location: ./login.php?registrado=true');
exit();
