<?php
// Headers
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

require_once '../includes/db_connect.php';

$method = $_SERVER['REQUEST_METHOD'];
$id = isset($_GET['id']) ? intval($_GET['id']) : null;
$rol = isset($_GET['rol']) ? $mysqli->real_escape_string($_GET['rol']) : null;

switch ($method) {
    case 'GET':
        // OBTENER USUARIOS (SIN DEVOLVER LA CONTRASEÑA POR SEGURIDAD)
        $sql = "SELECT id, nombre, apellido, email, telefono, rol, fecha_registro FROM usuarios";
        if ($id) {
            $sql .= " WHERE id = ?";
        } elseif ($rol) {
            // NUEVA LÓGICA PARA FILTRAR POR ROL
            $sql .= " WHERE rol = ?";
        }
        
        $stmt = $mysqli->prepare($sql);

        if ($id) {
            $stmt->bind_param("i", $id);
        } elseif ($rol) {
            $stmt->bind_param("s", $rol);
        }

        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($id && $result->num_rows > 0) {
            echo json_encode($result->fetch_assoc());
        } else {
            $users = [];
            while($row = $result->fetch_assoc()){ $users[] = $row; }
            echo json_encode($users);
        }
        break;

    // Los casos POST, PUT, y DELETE permanecen iguales que en la versión anterior.
    case 'POST':
        $data = json_decode(file_get_contents("php://input"));
        $password_hashed = password_hash($data->password, PASSWORD_DEFAULT);
        $sql = "INSERT INTO usuarios (nombre, apellido, email, password, telefono, rol) VALUES (?, ?, ?, ?, ?, ?)";
        $stmt = $mysqli->prepare($sql);
        $stmt->bind_param("ssssss", $data->nombre, $data->apellido, $data->email, $password_hashed, $data->telefono, $data->rol);
        if ($stmt->execute()) {
            http_response_code(201);
            echo json_encode(["message" => "Usuario creado.", "id" => $mysqli->insert_id]);
        } else {
            echo json_encode(["message" => "No se pudo crear el usuario."]);
        }
        break;

    case 'PUT':
        if (!$id) break;
        $data = json_decode(file_get_contents("php://input"));
        $sql = "UPDATE usuarios SET nombre = ?, apellido = ?, email = ?, telefono = ?, rol = ?";
        $params = [$data->nombre, $data->apellido, $data->email, $data->telefono, $data->rol];
        $types = "sssss";
        if(isset($data->password) && !empty($data->password)){
            $sql .= ", password = ?";
            $types .= "s";
            $params[] = password_hash($data->password, PASSWORD_DEFAULT);
        }
        $sql .= " WHERE id = ?";
        $types .= "i";
        $params[] = $id;
        $stmt = $mysqli->prepare($sql);
        $stmt->bind_param($types, ...$params);
        if ($stmt->execute()) {
            echo json_encode(["message" => "Usuario actualizado."]);
        } else {
            echo json_encode(["message" => "No se pudo actualizar el usuario."]);
        }
        break;

    case 'DELETE':
        if (!$id) break;
        $sql = "DELETE FROM usuarios WHERE id = ?";
        $stmt = $mysqli->prepare($sql);
        $stmt->bind_param("i", $id);
        if ($stmt->execute()) {
            echo json_encode(["message" => "Usuario eliminado."]);
        } else {
            echo json_encode(["message" => "No se pudo eliminar el usuario."]);
        }
        break;
}
$mysqli->close();
?>