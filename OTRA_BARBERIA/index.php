<?php
// Mantenemos estas líneas por ahora para ver cualquier error
ini_set('display_errors', 1);
error_reporting(E_ALL);

// Incluimos el encabezado
include 'includes/header.php';
?>

<div class="form-container">
    <h2>Iniciar Sesión</h2>
    <p>Bienvenido de nuevo a la barbería más exclusiva.</p>

    <form id="loginForm" action="backend/auth.php" method="POST">
        <div class="form-group">
            <label for="email">Correo Electrónico</label>
            <input type="email" id="email" name="email" required>
        </div>
        <div class="form-group">
            <label for="password">Contraseña</label>
            <input type="password" id="password" name="password" required>
        </div>
        <button type="submit" class="btn">Ingresar</button>
    </form>
    
    <a href="registro.php" class="form-link">¿No tienes una cuenta? Regístrate aquí</a>
</div>

<?php 
// Incluimos el pie de página
include 'includes/footer.php'; 
?>