<?php

// Aquí se valida el formulario de LOGIN (login.php).
// El botón del form tiene name="entrar"

include_once('../config/conexion.php');
require_once('../includes/funciones.php');

// Si no se viene del formulario, se vuelve al login
if (!filter_has_var(INPUT_POST, 'entrar')) {
    header('Location: ./login.php');
    exit();
}

// Se recogen los datos del formulario
$username = trim($_POST['username']);
$password = $_POST['password'];

// Se busca el usuario por su username
$stmt = $conn->prepare("SELECT id, nombre_real, password FROM tbl_usuarios WHERE username = :username");
$stmt->bindParam(':username', $username);
$stmt->execute();
$usuario = $stmt->fetch(PDO::FETCH_ASSOC); // false si no existe ese username

// password_verify compara la contraseña escrita con el hash BCRYPT guardado
// si es correcto se guardan los datos del usuario en la sesión y entra a la web
if ($usuario && password_verify($password, $usuario['password'])) {
    session_start();
    $_SESSION['id_usuario'] = $usuario['id'];
    $_SESSION['nombre_real'] = $usuario['nombre_real'];
    // marcamos que acaba de entrar para que suene el sonido de inicio una sola vez
    $_SESSION['sonido_inicio'] = true;
    header('Location: ../preguntas/preguntas.php');
    exit();
} else {
    // si el usuario no existe o la contraseña está mal, vuelve al login con el error
    header('Location: ./login.php?loginMal=true');
    exit();
}
