<?php include 'includes/header.php'; ?>

<div class="form-container">
    <h2>Crear Cuenta</h2>
    <p>Únete a nuestra comunidad y agenda tu cita con los mejores.</p>
    <form id="registroForm" action="backend/registro_handler.php" method="POST">
        <div class="form-group">
            <label for="nombre">Nombre</label>
            <input type="text" id="nombre" name="nombre" required>
        </div>
        <div class="form-group">
            <label for="apellido">Apellido</label>
            <input type="text" id="apellido" name="apellido" required>
        </div>
        <div class="form-group">
            <label for="email">Correo Electrónico</label>
            <input type="email" id="email" name="email" required>
        </div>
        <div class="form-group">
            <label for="telefono">Teléfono</label>
            <input type="tel" id="telefono" name="telefono">
        </div>
        <div class="form-group">
            <label for="password">Contraseña</label>
            <input type="password" id="password" name="password" required>
        </div>
        <button type="submit" class="btn">Registrarme</button>
    </form>
    <a href="index.php" class="form-link">¿Ya tienes una cuenta? Inicia sesión</a>
</div>

<?php include 'includes/footer.php'; ?>