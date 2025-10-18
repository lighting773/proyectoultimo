<?php
session_start(); // Iniciar la sesión para manejar mensajes de error o éxito
require_once '../includes/db_connect.php'; // Incluir la conexión a la BD

// Verificar que los datos lleguen por el método POST
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // 1. Recoger y limpiar los datos del formulario
    $nombre = $mysqli->real_escape_string($_POST['nombre']);
    $apellido = $mysqli->real_escape_string($_POST['apellido']);
    $email = $mysqli->real_escape_string($_POST['email']);
    $telefono = $mysqli->real_escape_string($_POST['telefono']);
    $password = $_POST['password'];

    // 2. Validar que los campos no estén vacíos (validación básica)
    if (empty($nombre) || empty($apellido) || empty($email) || empty($password)) {
        die("Error: Todos los campos son obligatorios.");
    }

    // 3. Verificar si el correo ya existe en la base de datos
    $sql_check = "SELECT id FROM usuarios WHERE email = '$email'";
    $result_check = $mysqli->query($sql_check);
    if ($result_check->num_rows > 0) {
        die("Error: El correo electrónico ya está registrado. Por favor, utiliza otro.");
    }

    // 4. Encriptar la contraseña (¡MUY IMPORTANTE!)
    // NUNCA guardes contraseñas en texto plano.
    $password_hashed = password_hash($password, PASSWORD_DEFAULT);

    // 5. Preparar la consulta SQL para insertar el nuevo usuario
    $sql_insert = "INSERT INTO usuarios (nombre, apellido, email, password, telefono, rol) VALUES ('$nombre', '$apellido', '$email', '$password_hashed', '$telefono', 'cliente')";

    // 6. Ejecutar la consulta y redirigir
    if ($mysqli->query($sql_insert)) {
        // Si el registro es exitoso, redirigir al login
        header('Location: ../index.php?status=registrado');
        exit();
    } else {
        // Si hay un error, mostrarlo
        die("Error al registrar el usuario: " . $mysqli->error);
    }

    // Cerrar la conexión
    $mysqli->close();
}
?>