<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: GET, POST");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");


require_once '../includes/db_connect.php';

$method = $_SERVER['REQUEST_METHOD'];

switch ($method) {
    case 'GET':
        // Obtener todas las citas
        $sql = "SELECT c.id, s.nombre_servicio, CONCAT(u_cliente.nombre, ' ', u_cliente.apellido) AS cliente, CONCAT(u_barbero.nombre, ' ', u_barbero.apellido) AS barbero, c.fecha_hora, c.estado 
                FROM citas c
                JOIN servicios s ON c.id_servicio = s.id
                JOIN usuarios u_cliente ON c.id_usuario = u_cliente.id
                JOIN barberos b ON c.id_barbero = b.id
                JOIN usuarios u_barbero ON b.id_usuario = u_barbero.id
                ORDER BY c.fecha_hora DESC";
        $result = $mysqli->query($sql);
        $citas = [];
        while($row = $result->fetch_assoc()){
            $citas[] = $row;
        }
        http_response_code(200);
        echo json_encode($citas);
        break;

    case 'POST':
        // Crear una nueva cita
        $data = json_decode(file_get_contents("php://input"));

        // Validar que los datos necesarios están presentes
        if (!isset($data->id_usuario) || !isset($data->id_barbero) || !isset($data->id_servicio) || !isset($data->fecha_hora)) {
            http_response_code(400); // Bad Request
            echo json_encode(["message" => "Datos incompletos para crear la cita."]);
            break;
        }
        
        $id_usuario = $mysqli->real_escape_string($data->id_usuario);
        $id_barbero = $mysqli->real_escape_string($data->id_barbero);
        $id_servicio = $mysqli->real_escape_string($data->id_servicio);
        $fecha_hora = $mysqli->real_escape_string($data->fecha_hora);

        $sql = "INSERT INTO citas (id_usuario, id_barbero, id_servicio, fecha_hora, estado) VALUES ('$id_usuario', '$id_barbero', '$id_servicio', '$fecha_hora', 'agendada')";

        if ($mysqli->query($sql)) {
            $last_id = $mysqli->insert_id;
            http_response_code(201); // Created
            echo json_encode(["message" => "Cita creada con éxito.", "id" => $last_id]);
        } else {
            http_response_code(500); // Internal Server Error
            echo json_encode(["message" => "Error al crear la cita.", "error" => $mysqli->error]);
        }
        break;

    default:
        http_response_code(405); // Method Not Allowed
        echo json_encode(["message" => "Método no permitido."]);
        break;
}

$mysqli->close();
?>