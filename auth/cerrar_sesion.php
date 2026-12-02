<?php

// Cierra la sesión del usuario y vuelve al login
session_start();

// Destruimos todas las variables de sesión
session_unset();

// Destruimos la sesión
session_destroy();

// Volvemos a la pantalla de inicio
header('Location: ./login.php');

exit();
