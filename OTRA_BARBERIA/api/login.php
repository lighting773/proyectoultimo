<?php
session_start();
header("Content-Type: application/json; charset=UTF-8");
require_once '../includes/db_connect.php';

// Lee los datos JSON que envió el mesero (JavaScript)
$data = json_decode(file_get_contents("php://input"));

$email = $mysqli->real_escape_string($data->email);
$password = $mysqli->real_escape_string($data->password);

$response = ["success" => false, "message" => ""];

$sql = "SELECT id, nombre, password, rol FROM usuarios WHERE email = ?";
$stmt = $mysqli->prepare($sql);
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();

if ($result && $result->num_rows == 1) {
    $usuario = $result->fetch_assoc();
    if (password_verify($password, $usuario['password'])) {
        // Contraseña correcta: prepara una respuesta exitosa en JSON
        $_SESSION['loggedin'] = true;
        $_SESSION['user_id'] = $usuario['id'];
        $_SESSION['user_nombre'] = $usuario['nombre'];
        $_SESSION['user_rol'] = $usuario['rol'];
        
        $response["success"] = true;
        $response["message"] = "¡Inicio de sesión exitoso!";
        $response["rol"] = $usuario['rol'];
    } else {
        // Contraseña incorrecta: prepara una respuesta de error en JSON
        $response["message"] = "Contraseña incorrecta.";
    }
} else {
    // Usuario no encontrado: prepara una respuesta de error en JSON
    $response["message"] = "Usuario no encontrado.";
}

// Devuelve la respuesta final al mesero (JavaScript)
echo json_encode($response);

$mysqli->close();
?>