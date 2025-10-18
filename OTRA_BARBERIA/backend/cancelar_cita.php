<?php
session_start();
require '../includes/db_connect.php';

// Proteger: solo usuarios logueados pueden cancelar
if (!isset($_SESSION['loggedin'])) {
    header('Location: ../index.php');
    exit();
}

if (isset($_GET['id'])) {
    $id_cita = $mysqli->real_escape_string($_GET['id']);
    $id_usuario = $_SESSION['user_id'];

    // Actualizar el estado de la cita a 'cancelada'
    // IMPORTANTE: Asegurarse de que el usuario solo pueda cancelar SUS PROPIAS citas
    $sql = "UPDATE citas SET estado = 'cancelada' WHERE id = '$id_cita' AND id_usuario = '$id_usuario'";

    if ($mysqli->query($sql)) {
        header('Location: ../citas.php?status=cancelled');
    } else {
        header('Location: ../citas.php?status=error&msg=' . urlencode($mysqli->error));
    }
    exit();
}
?>
