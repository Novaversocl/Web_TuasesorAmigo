<?php
// Comprueba si el método de solicitud es POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Obtiene y decodifica los datos JSON del cuerpo de la solicitud
    $input = json_decode(file_get_contents('php://input'), true);

    // Filtra y sanitiza los datos del formulario
    $remitente = filter_var($input['email'], FILTER_SANITIZE_EMAIL);
    $nombre = $input['nombre'];
    $apellido = $input['apellido'];
    $mensaje = $input['mensaje'];
    $recaptcha_response = $input['g-recaptcha-response'];

    // Valida reCAPTCHA
    $recaptcha_secret = '6LdbRY8rAAAAAJ0WDPK-rq0J5FFSpjU1rwnrQ1FB'; // Cambia esto por tu clave secreta de reCAPTCHA
    $response = file_get_contents("https://www.google.com/recaptcha/api/siteverify?secret=$recaptcha_secret&response=$recaptcha_response");
    $responseKeys = json_decode($response, true);

    if ($responseKeys["success"]) {
        // Define el destinatario del correo
        $destinatario = 'contacto@tuasesoramigo.cl'; // Cambia esto por el email del destinatario
        $asunto = '=?UTF-8?B?'.base64_encode('Consulta Página Web').'?=';

        // Construye el cuerpo del correo en formato HTML
        $cuerpo = '<!DOCTYPE html>';
        $cuerpo .= '<html lang="es">';
        $cuerpo .= '<head>';
        $cuerpo .= '<meta charset="UTF-8">';
        $cuerpo .= '</head>';
        $cuerpo .= '<body>';
        $cuerpo .= '<p><strong>Nombre:</strong> ' . $nombre . '</p>';
        $cuerpo .= '<p><strong>Apellido:</strong> ' . $apellido . '</p>';
        $cuerpo .= '<p><strong>Email:</strong> ' . $remitente . '</p>';
        $cuerpo .= '<p><strong>Mensaje:</strong>' . $mensaje . '</p>';
        $cuerpo .= '</body>';
        $cuerpo .= '</html>';

        // Configura los encabezados del correo
        $headers  = "MIME-Version: 1.0\r\n";
        $headers .= "Content-type: text/html; charset=UTF-8\r\n";
        $headers .= "X-Priority: 3\r\n";
        $headers .= "X-MSMail-Priority: Normal\r\n";
        $headers .= "X-Mailer: php\r\n";
        $headers .= "From: \"" . $nombre . " " . $apellido . "\" <" . $remitente . ">\r\n";

        // Envía el correo
        if (mail($destinatario, $asunto, $cuerpo, $headers)) {
            // Si el correo se envía correctamente, devuelve el mensaje de confirmación
            echo '<p>¡Gracias! Tu mensaje ha sido recibido <i class="fa-solid fa-envelope-circle-check fa-bounce" style="color: #FFD43B;"></i> </p>';
        } else {
            // Si hay un error al enviar el correo, devuelve un mensaje de error
            echo '<p>Error al enviar el correo.</p><p>Por favor, intenta nuevamente más tarde.</p>';
        }
    } else {
        // El reCAPTCHA no fue validado
        echo '<p>Por favor, completa el reCAPTCHA.</p>';
    }
} else {
    // Si no se recibió un POST request, muestra un mensaje de error
    echo '<p>Método de solicitud no válido.</p>';
}
?>


<!-- Funcionando 09-06-2024 novaverso.cl -->