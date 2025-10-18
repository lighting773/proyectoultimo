<?php
// 1. Iniciar sesión y conectar a la BD
session_start();
require 'includes/db_connect.php';

// 2. Proteger la página: si no hay sesión de cliente, redirigir al login
if (!isset($_SESSION['loggedin']) || $_SESSION['user_rol'] != 'cliente') {
    header('Location: index.php');
    exit();
}

// 3. Obtener el ID del usuario de la sesión
$id_usuario = $_SESSION['user_id'];

// --- LÓGICA PARA CARGAR DATOS ---
// Cargar lista de servicios
$servicios_result = $mysqli->query("SELECT id, nombre_servicio, precio, duracion_estimada FROM servicios ORDER BY nombre_servicio");

// Cargar lista de barberos
$barberos_result = $mysqli->query(
    "SELECT b.id, u.nombre, u.apellido FROM barberos b JOIN usuarios u ON b.id_usuario = u.id"
);

// Cargar las citas del usuario actual
$citas_result = $mysqli->query(
    "SELECT c.id, s.nombre_servicio, u.nombre as nombre_barbero, c.fecha_hora, c.estado 
     FROM citas c
     JOIN servicios s ON c.id_servicio = s.id
     JOIN barberos b ON c.id_barbero = b.id
     JOIN usuarios u ON b.id_usuario = u.id
     WHERE c.id_usuario = $id_usuario
     ORDER BY c.fecha_hora DESC"
);

// --- INCLUIR HEADER ---
include 'includes/header.php';
?>

<h2>Hola, <?php echo htmlspecialchars($_SESSION['user_nombre']); ?>. ¡Agenda tu próxima cita!</h2>

<div class="dashboard-grid">
    <div class="card">
        <h3>Agendar Nueva Cita</h3>
        <form action="backend/agendar_cita.php" method="POST">
            <div class="form-group">
                <label for="servicio">Elige un Servicio:</label>
                <select name="id_servicio" id="servicio" required>
                    <option value="">-- Selecciona --</option>
                    <?php while ($servicio = $servicios_result->fetch_assoc()): ?>
                        <option value="<?php echo $servicio['id']; ?>">
                            <?php echo htmlspecialchars($servicio['nombre_servicio']); ?> - $<?php echo number_format($servicio['precio']); ?>
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>
            <div class="form-group">
                <label for="barbero">Elige tu Barbero:</label>
                <select name="id_barbero" id="barbero" required>
                    <option value="">-- Selecciona --</option>
                    <?php while ($barbero = $barberos_result->fetch_assoc()): ?>
                        <option value="<?php echo $barbero['id']; ?>">
                            <?php echo htmlspecialchars($barbero['nombre'] . ' ' . $barbero['apellido']); ?>
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>
            <div class="form-group">
                <label for="fecha_hora">Fecha y Hora:</label>
                <input type="datetime-local" id="fecha_hora" name="fecha_hora" required>
            </div>
            <button type="submit" class="btn">Confirmar Cita</button>
        </form>
    </div>

    <div class="card citas-lista">
        <h3>Mis Citas</h3>
        <?php if ($citas_result->num_rows > 0): ?>
            <ul>
                <?php while ($cita = $citas_result->fetch_assoc()): ?>
                    <li class="<?php echo $cita['estado']; ?>">
                        <div>
                            <strong><?php echo htmlspecialchars($cita['nombre_servicio']); ?></strong> con <?php echo htmlspecialchars($cita['nombre_barbero']); ?><br>
                            <em><?php echo date("d/m/Y \a \l\a\s h:i A", strtotime($cita['fecha_hora'])); ?></em><br>
                            Estado: <span class="estado"><?php echo ucfirst($cita['estado']); ?></span>
                        </div>
                        <?php if ($cita['estado'] == 'agendada'): ?>
                            <a href="backend/cancelar_cita.php?id=<?php echo $cita['id']; ?>" class="btn btn-cancelar" onclick="return confirm('¿Estás seguro de que quieres cancelar esta cita?');">Cancelar</a>
                        <?php endif; ?>
                    </li>
                <?php endwhile; ?>
            </ul>
        <?php else: ?>
            <p>Aún no tienes citas agendadas. ¡Anímate a reservar una!</p>
        <?php endif; ?>
    </div>
</div>

<?php include 'includes/footer.php'; ?>