<?php
// Comprueba si el método de solicitud es POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Obtiene y decodifica los datos JSON del cuerpo de la solicitud
    $input = json_decode(file_get_contents('php://input'), true);

    // Filtra y sanitiza los datos del formulario
    $remitente = filter_var($input['email'], FILTER_SANITIZE_EMAIL);
    $nombre = htmlspecialchars($input['nombre']);
    $apellido = htmlspecialchars($input['apellido']);
    $mensaje = htmlspecialchars($input['mensaje']);

    // Define el destinatario del correo
    $destinatario = 'contacto@tuasesoramigo.cl'; // Cambia esto por el email del destinatario
    $asunto = 'Consulta Página Web'; // Asunto del correo

    // Construye el cuerpo del correo
    $cuerpo = "Nombre: " . $nombre . "\r\n";
    $cuerpo .= "Apellido: " . $apellido . "\r\n";
    $cuerpo .= "Email: " . $remitente . "\r\n";
    $cuerpo .= "Mensaje: " . $mensaje . "\r\n";

    // Configura los encabezados del correo
    $headers  = "MIME-Version: 1.0\n";
    $headers .= "Content-type: text/plain; charset=utf-8\n";
    $headers .= "X-Priority: 3\n";
    $headers .= "X-MSMail-Priority: Normal\n";
    $headers .= "X-Mailer: php\n";
    $headers .= "From: \"" . $nombre . " " . $apellido . "\" <" . $remitente . ">\n";

    // Envía el correo
    if (mail($destinatario, $asunto, $cuerpo, $headers)) {
        // Si el correo se envía correctamente, devuelve el mensaje de confirmación
        echo '<p>¡Gracias! Tu mensaje ha sido recibido <i class="fa-solid fa-envelope-circle-check fa-bounce" style="color: #FFD43B;"></i> </p>';
        

    } else {
        // Si hay un error al enviar el correo, devuelve un mensaje de error
        echo '<p>Error al enviar el correo.</p><p>Por favor, intenta nuevamente más tarde.</p>';
    }
} else {
    // Si no se recibió un POST request, muestra un mensaje de error
    echo '<p>Método de solicitud no válido.</p>';
}
?>
