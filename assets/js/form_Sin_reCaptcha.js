document.addEventListener("DOMContentLoaded", function () {
    const form = document.getElementById('contact-form');
    
    form.addEventListener('submit', function (event) {
        event.preventDefault(); // Previene el comportamiento por defecto del formulario

        const formData = new FormData(form);
        const data = {};
        formData.forEach((value, key) => { data[key] = value });

        fetch('assets/php/send_email_Sin_reCaptcha.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify(data)
        })
        .then(response => response.text())
        .then(data => {
            // Muestra el mensaje de confirmación
            document.getElementById('message-status').innerHTML = data;

             // Limpia los campos del formulario
             form.reset();
        })
        .catch(error => {
            document.getElementById('message-status').textContent = 'Error al enviar el correo.';
        });
    });
});
