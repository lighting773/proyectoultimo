document.addEventListener('DOMContentLoaded', function() {
    
    // El mesero está atento al formulario de login
    const loginForm = document.getElementById('loginForm');

    if (loginForm) {
        loginForm.addEventListener('submit', function(event) {
            // 1. Detiene el comportamiento por defecto (la recarga de la página)
            event.preventDefault(); 
            console.log('El mesero ha interceptado el envío del formulario.');

            // 2. Recoge los datos del formulario (la orden del cliente)
            const formData = new FormData(loginForm);
            const data = Object.fromEntries(formData.entries());

            // 3. El mesero va a la cocina (la API) con la orden
            // Usamos la función "fetch" para hablar con nuestra API
            fetch('api/login.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify(data) // Convertimos la orden a JSON
            })
            .then(response => response.json()) // El mesero recibe el plato y lo traduce de JSON
            .then(result => {
                // 4. El mesero le da la respuesta al cliente
                console.log('La cocina respondió:', result);
                if (result.success) {
                    alert(result.message); // Muestra un mensaje de éxito
                    // Redirige a la página correcta según el rol
                    if (result.rol === 'barbero') {
                        window.location.href = 'admin_dashboard.php';
                    } else {
                        window.location.href = 'citas.php';
                    }
                } else {
                    alert('Error: ' + result.message); // Muestra un mensaje de error
                }
            })
            .catch(error => {
                console.error('Error en la comunicación con la cocina:', error);
                alert('Ocurrió un error de conexión. Inténtalo de nuevo.');
            });
        });
    }
});