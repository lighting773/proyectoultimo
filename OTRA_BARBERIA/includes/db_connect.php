<?php
// Configuración de la base de datos
$db_host = 'localhost';     // Generalmente es localhost en Laragon
$db_name = 'barberia_db';   // El nombre que le dimos a nuestra BD
$db_user = 'root';          // Usuario por defecto en Laragon
$db_pass = '';              // Contraseña por defecto en Laragon es vacía

// Crear la conexión usando MySQLi
$mysqli = new mysqli($db_host, $db_user, $db_pass, $db_name);

// Verificar si la conexión falló
if ($mysqli->connect_error) {
    die('Error de Conexión (' . $mysqli->connect_errno . ') ' . $mysqli->connect_error);
}

// Opcional: Establecer el juego de caracteres a UTF-8 para evitar problemas con tildes y ñ
$mysqli->set_charset('utf8');

?>