<?php
// Headers
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

require_once '../includes/db_connect.php';

$method = $_SERVER['REQUEST_METHOD'];
$id = isset($_GET['id']) ? intval($_GET['id']) : null;

switch ($method) {
    case 'GET':
        // Unimos con la tabla usuarios para obtener el nombre del barbero
        $sql = "SELECT b.id, b.id_usuario, u.nombre, u.apellido, b.especialidad 
                FROM barberos b 
                JOIN usuarios u ON b.id_usuario = u.id" . ($id ? " WHERE b.id = ?" : "");
        $stmt = $mysqli->prepare($sql);
        if ($id) {
            $stmt->bind_param("i", $id);
        }
        $stmt->execute();
        $result = $stmt->get_result();
        if ($id) {
            echo json_encode($result->fetch_assoc());
        } else {
            $barberos = [];
            while($row = $result->fetch_assoc()){ $barberos[] = $row; }
            echo json_encode($barberos);
        }
        break;

    case 'POST':
        // Crear un nuevo registro de barbero (asignar rol)
        $data = json_decode(file_get_contents("php://input"));
        $sql = "INSERT INTO barberos (id_usuario, especialidad) VALUES (?, ?)";
        $stmt = $mysqli->prepare($sql);
        $stmt->bind_param("is", $data->id_usuario, $data->especialidad);
        if ($stmt->execute()) {
            // No olvides cambiar tambien el rol en la tabla 'usuarios'
            $update_rol = $mysqli->prepare("UPDATE usuarios SET rol = 'barbero' WHERE id = ?");
            $update_rol->bind_param("i", $data->id_usuario);
            $update_rol->execute();
            
            http_response_code(201);
            echo json_encode(["message" => "Rol de barbero asignado."]);
        } else {
            echo json_encode(["message" => "No se pudo asignar el rol."]);
        }
        break;

    case 'PUT':
        // Actualizar la especialidad de un barbero
        if (!$id) break;
        $data = json_decode(file_get_contents("php://input"));
        $sql = "UPDATE barberos SET especialidad = ? WHERE id = ?";
        $stmt = $mysqli->prepare($sql);
        $stmt->bind_param("si", $data->especialidad, $id);
        if ($stmt->execute()) {
            echo json_encode(["message" => "Barbero actualizado."]);
        } else {
            echo json_encode(["message" => "No se pudo actualizar."]);
        }
        break;

    case 'DELETE':
        // Eliminar el rol de barbero
        if (!$id) break;
        $sql = "DELETE FROM barberos WHERE id = ?";
        $stmt = $mysqli->prepare($sql);
        $stmt->bind_param("i", $id);
        if ($stmt->execute()) {
            echo json_encode(["message" => "Rol de barbero eliminado."]);
        } else {
            echo json_encode(["message" => "No se pudo eliminar."]);
        }
        break;
}

$mysqli->close();
?>