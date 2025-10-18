<?php
session_start();
require '../includes/db_connect.php';

// Proteger: solo usuarios logueados pueden agendar
if (!isset($_SESSION['loggedin'])) {
    header('Location: ../index.php');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Recoger datos
    $id_usuario = $_SESSION['user_id'];
    $id_servicio = $mysqli->real_escape_string($_POST['id_servicio']);
    $id_barbero = $mysqli->real_escape_string($_POST['id_barbero']);
    $fecha_hora = $mysqli->real_escape_string($_POST['fecha_hora']);

    // TODO: Añadir validación avanzada (ej. no agendar en el pasado, no agendar si el barbero ya está ocupado)
    
    // Insertar la cita en la base de datos
    $sql = "INSERT INTO citas (id_usuario, id_barbero, id_servicio, fecha_hora, estado) VALUES ('$id_usuario', '$id_barbero', '$id_servicio', '$fecha_hora', 'agendada')";

    if ($mysqli->query($sql)) {
        header('Location: ../citas.php?status=success');
    } else {
        header('Location: ../citas.php?status=error&msg=' . urlencode($mysqli->error));
    }
    exit();
}
?>

