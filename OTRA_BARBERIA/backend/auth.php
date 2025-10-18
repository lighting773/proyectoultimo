<?php
session_start(); // Siempre iniciar la sesión al principio
require_once '../includes/db_connect.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // 1. Recoger y limpiar datos
    $email = $mysqli->real_escape_string($_POST['email']);
    $password = $_POST['password'];

    // 2. Buscar al usuario por su email
    $sql = "SELECT id, nombre, password, rol FROM usuarios WHERE email = '$email'";
    $result = $mysqli->query($sql);

    if ($result && $result->num_rows == 1) {
        // Usuario encontrado, ahora verificamos la contraseña
        $usuario = $result->fetch_assoc();

        if (password_verify($password, $usuario['password'])) {
            // Contraseña correcta. ¡Creamos la sesión!
            $_SESSION['loggedin'] = true;
            $_SESSION['user_id'] = $usuario['id'];
            $_SESSION['user_nombre'] = $usuario['nombre'];
            $_SESSION['user_rol'] = $usuario['rol'];

            // Redirigir según el rol
            if ($usuario['rol'] == 'barbero') {
                header('Location: ../admin_dashboard.php');
            } else {
                header('Location: ../citas.php');
            }
            exit(); // Es importante terminar el script después de redirigir
        } else {
            // Contraseña incorrecta
            header('Location: ../index.php?error=credenciales');
            exit();
        }
    } else {
        // Usuario no encontrado
        header('Location: ../index.php?error=credenciales');
        exit();
    }
    
    $mysqli->close();
}
?>