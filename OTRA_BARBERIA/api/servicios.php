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
        $sql = "SELECT * FROM servicios" . ($id ? " WHERE id = ?" : "");
        $stmt = $mysqli->prepare($sql);
        if ($id) {
            $stmt->bind_param("i", $id);
        }
        $stmt->execute();
        $result = $stmt->get_result();
        if ($id) {
            echo json_encode($result->fetch_assoc());
        } else {
            $servicios = [];
            while($row = $result->fetch_assoc()){ $servicios[] = $row; }
            echo json_encode($servicios);
        }
        break;

    case 'POST':
        $data = json_decode(file_get_contents("php://input"));
        $sql = "INSERT INTO servicios (nombre_servicio, descripcion, precio, duracion_estimada) VALUES (?, ?, ?, ?)";
        $stmt = $mysqli->prepare($sql);
        $stmt->bind_param("ssdi", $data->nombre_servicio, $data->descripcion, $data->precio, $data->duracion_estimada);
        if ($stmt->execute()) {
            http_response_code(201);
            echo json_encode(["message" => "Servicio creado.", "id" => $mysqli->insert_id]);
        } else {
            echo json_encode(["message" => "No se pudo crear el servicio."]);
        }
        break;

    case 'PUT':
        if (!$id) break;
        $data = json_decode(file_get_contents("php://input"));
        $sql = "UPDATE servicios SET nombre_servicio = ?, descripcion = ?, precio = ?, duracion_estimada = ? WHERE id = ?";
        $stmt = $mysqli->prepare($sql);
        $stmt->bind_param("ssdii", $data->nombre_servicio, $data->descripcion, $data->precio, $data->duracion_estimada, $id);
        if ($stmt->execute()) {
            echo json_encode(["message" => "Servicio actualizado."]);
        } else {
            echo json_encode(["message" => "No se pudo actualizar el servicio."]);
        }
        break;

    case 'DELETE':
        if (!$id) break;
        $sql = "DELETE FROM servicios WHERE id = ?";
        $stmt = $mysqli->prepare($sql);
        $stmt->bind_param("i", $id);
        if ($stmt->execute()) {
            echo json_encode(["message" => "Servicio eliminado."]);
        } else {
            echo json_encode(["message" => "No se pudo eliminar el servicio."]);
        }
        break;
}

$mysqli->close();
?>