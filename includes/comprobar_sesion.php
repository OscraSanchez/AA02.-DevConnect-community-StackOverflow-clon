<?php

// Este archivo se incluye al principio de TODAS las páginas que requieren haber iniciado sesión.
// Si no hay sesión iniciada, se vuelve a la pantalla de login (auth/login.php).
session_start();

// el id del usuario se guarda en la sesión al hacer login (validar_login.php)
if (!isset($_SESSION['id_usuario'])) {
    header('Location: ../auth/login.php');
    exit();
}

// Si hay sesión, dejamos preparadas la conexión y las funciones para la página
include_once('../config/conexion.php');
include_once('../includes/funciones.php');
