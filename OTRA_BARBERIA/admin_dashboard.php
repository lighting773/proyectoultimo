<?php
session_start();
require 'includes/db_connect.php';

// Proteger la página: solo para barberos logueados
if (!isset($_SESSION['loggedin']) || $_SESSION['user_rol'] != 'barbero') {
    header('Location: index.php');
    exit();
}

// Obtener el ID del barbero a través de su ID de usuario
$id_usuario_barbero = $_SESSION['user_id'];
$barbero_info_query = $mysqli->query("SELECT id FROM barberos WHERE id_usuario = $id_usuario_barbero");
$barbero_info = $barbero_info_query->fetch_assoc();
$id_barbero = $barbero_info['id'];

// Cargar las citas asignadas a ESTE barbero
$citas_result = $mysqli->query(
    "SELECT c.id, s.nombre_servicio, u.nombre as nombre_cliente, u.apellido as apellido_cliente, c.fecha_hora, c.estado
     FROM citas c
     JOIN servicios s ON c.id_servicio = s.id
     JOIN usuarios u ON c.id_usuario = u.id
     WHERE c.id_barbero = $id_barbero
     ORDER BY c.fecha_hora ASC"
);

include 'includes/header.php';
?>

<h2>Panel de Administración de Citas</h2>
<p>Bienvenido, Barbero <?php echo htmlspecialchars($_SESSION['user_nombre']); ?>. Aquí están tus próximas citas.</p>

<div class="card citas-lista">
    <h3>Tus Citas Agendadas</h3>
    <?php if ($citas_result->num_rows > 0): ?>
        <ul>
            <?php while ($cita = $citas_result->fetch_assoc()): ?>
                <li class="<?php echo $cita['estado']; ?>">
                    <div>
                        <strong><?php echo htmlspecialchars($cita['nombre_servicio']); ?></strong> para <?php echo htmlspecialchars($cita['nombre_cliente'] . ' ' . $cita['apellido_cliente']); ?><br>
                        <em><?php echo date("d/m/Y \a \l\a\s h:i A", strtotime($cita['fecha_hora'])); ?></em><br>
                        Estado: <span class="estado"><?php echo ucfirst($cita['estado']); ?></span>
                    </div>
                    </li>
            <?php endwhile; ?>
        </ul>
    <?php else: ?>
        <p>No tienes citas en tu agenda por el momento.</p>
    <?php endif; ?>
</div>

<?php include 'includes/footer.php'; ?>