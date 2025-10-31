document.addEventListener('DOMContentLoaded', function() {
    const loginForm = document.getElementById('login-form');
    const errorMessage = document.getElementById('error-message');

    if (loginForm) {
        loginForm.addEventListener('submit', function(e) {
            e.preventDefault();

            const username = document.getElementById('username').value;
            const password = document.getElementById('password').value;

            fetch('api/login.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({ username, password })
            })
            .then(response => response.json())
            .then(data => {
                const successMessage = document.getElementById('success-message');
                const errorImage = document.getElementById('error-image');

                if (data.success) {
                    successMessage.textContent = 'Autenticación satisfactoria';
                    successMessage.style.display = 'block';
                    errorMessage.style.display = 'none';
                    errorImage.style.display = 'none';
                    setTimeout(() => {
                        window.location.href = 'dashboard.php';
                    }, 1500); // Redirect after 1.5 seconds
                } else {
                    errorMessage.textContent = 'Error en la autenticación';
                    errorMessage.style.display = 'block';
                    errorImage.style.display = 'block';
                    successMessage.style.display = 'none';
                }
            })
            .catch(error => {
                console.error('Error:', error);
                errorMessage.textContent = 'No se pudo conectar con el servidor.';
                errorMessage.style.display = 'block';
            });
        });
    }
});