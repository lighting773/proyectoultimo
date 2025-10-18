<?php
// Headers para permitir el acceso y definir el tipo de contenido.
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

require_once '../includes/db_connect.php';

$method = $_SERVER['REQUEST_METHOD'];

// Obtener el ID de la cita de la URL (si se proporciona)
// Ejemplo: .../citas.php?id=5
$id = isset($_GET['id']) ? intval($_GET['id']) : null;

switch ($method) {
    // --- PODER #1: LEER CITAS ---
    case 'GET':
        if ($id) {
            // Obtener una sola cita por su ID
            $sql = "SELECT * FROM citas WHERE id = ?";
            $stmt = $mysqli->prepare($sql);
            $stmt->bind_param("i", $id);
            $stmt->execute();
            $result = $stmt->get_result();
            if ($result->num_rows > 0) {
                http_response_code(200); // OK
                echo json_encode($result->fetch_assoc());
            } else {
                http_response_code(404); // Not Found
                echo json_encode(["message" => "Cita no encontrada con el ID proporcionado."]);
            }
        } else {
            // Obtener todas las citas con nombres en lugar de solo IDs
            $sql = "SELECT c.id, s.nombre_servicio, CONCAT(u_cliente.nombre, ' ', u_cliente.apellido) AS cliente, CONCAT(u_barbero.nombre, ' ', u_barbero.apellido) AS barbero, c.fecha_hora, c.estado 
                    FROM citas c
                    JOIN servicios s ON c.id_servicio = s.id
                    JOIN usuarios u_cliente ON c.id_usuario = u_cliente.id
                    JOIN barberos b ON c.id_barbero = b.id
                    JOIN usuarios u_barbero ON b.id_usuario = u_barbero.id
                    ORDER BY c.fecha_hora DESC";
            $result = $mysqli->query($sql);
            $citas = [];
            while($row = $result->fetch_assoc()){ $citas[] = $row; }
            http_response_code(200); // OK
            echo json_encode($citas);
        }
        break;

    // --- PODER #2: CREAR UNA CITA ---
    case 'POST':
        $data = json_decode(file_get_contents("php://input"));
        if (!isset($data->id_usuario) || !isset($data->id_barbero) || !isset($data->id_servicio) || !isset($data->fecha_hora)) {
            http_response_code(400); // Bad Request
            echo json_encode(["message" => "Datos incompletos. Se necesita id_usuario, id_barbero, id_servicio y fecha_hora."]);
            break;
        }
        $sql = "INSERT INTO citas (id_usuario, id_barbero, id_servicio, fecha_hora, estado) VALUES (?, ?, ?, ?, 'agendada')";
        $stmt = $mysqli->prepare($sql);
        $stmt->bind_param("iiis", $data->id_usuario, $data->id_barbero, $data->id_servicio, $data->fecha_hora);
        if ($stmt->execute()) {
            http_response_code(201); // Created
            echo json_encode(["message" => "Cita creada con éxito.", "id_cita_creada" => $mysqli->insert_id]);
        } else {
            http_response_code(503); // Service Unavailable
            echo json_encode(["message" => "No se pudo crear la cita."]);
        }
        break;

    // --- PODER #3: ACTUALIZAR UNA CITA ---
    case 'PUT':
        if (!$id) {
            http_response_code(400); // Bad Request
            echo json_encode(["message" => "ID de cita no proporcionado en la URL."]);
            break;
        }
        $data = json_decode(file_get_contents("php://input"));
        if (!isset($data->estado)) {
            http_response_code(400); // Bad Request
            echo json_encode(["message" => "Datos para actualizar incompletos. Se necesita 'estado'."]);
            break;
        }
        $sql = "UPDATE citas SET estado = ? WHERE id = ?";
        $stmt = $mysqli->prepare($sql);
        $stmt->bind_param("si", $data->estado, $id);
        if ($stmt->execute() && $stmt->affected_rows > 0) {
            http_response_code(200); // OK
            echo json_encode(["message" => "Cita actualizada correctamente."]);
        } else {
            http_response_code(404); // Not Found or error
            echo json_encode(["message" => "No se pudo actualizar la cita o no se encontró el ID."]);
        }
        break;

    // --- PODER #4: ELIMINAR/CANCELAR UNA CITA ---
    case 'DELETE':
        if (!$id) {
            http_response_code(400); // Bad Request
            echo json_encode(["message" => "ID de cita no proporcionado en la URL."]);
            break;
        }
        $sql = "DELETE FROM citas WHERE id = ?";
        $stmt = $mysqli->prepare($sql);
        $stmt->bind_param("i", $id);
        if ($stmt->execute() && $stmt->affected_rows > 0) {
            http_response_code(200); // OK
            echo json_encode(["message" => "Cita eliminada permanentemente."]);
        } else {
            http_response_code(404); // Not Found or error
            echo json_encode(["message" => "No se pudo eliminar la cita o no se encontró el ID."]);
        }
        break;

    default:
        http_response_code(405); // Method Not Allowed
        echo json_encode(["message" => "Método no permitido."]);
        break;
}

$mysqli->close();
?>if