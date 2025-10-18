<?php
session_start(); // Acceder a la sesión actual
session_unset(); // Limpiar todas las variables de sesión
session_destroy(); // Destruir la sesión

// Redirigir al usuario a la página de inicio
header('Location: index.php?status=logout');
exit();
?>
