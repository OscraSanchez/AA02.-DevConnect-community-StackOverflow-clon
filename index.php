<?php
// Punto de entrada de la web: según haya sesión o no, se envía a una página u otra.
session_start();

// si ya ha iniciado sesión va a las preguntas, si no, al login
if (isset($_SESSION['id_usuario'])) {
    header('Location: ./preguntas/preguntas.php');
} else {
    header('Location: ./auth/login.php');
}
exit();
