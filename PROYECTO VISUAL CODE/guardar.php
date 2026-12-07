<?php
// Aquí se reciben los datos del formulario de contacto
$nombre  = isset($_POST['nombre'])  ? trim($_POST['nombre'])  : "";
$correo  = isset($_POST['correo'])  ? trim($_POST['correo'])  : "";
$asunto  = isset($_POST['asunto'])  ? trim($_POST['asunto'])  : "";
$mensaje = isset($_POST['mensaje']) ? trim($_POST['mensaje']) : "";

// Validación también del lado del servidor
if ($nombre == "" || $correo == "" || $mensaje == "") {
    $texto = "Faltan datos: revisa el formulario.";
} else {
    // Se guarda el mensaje en un archivo de texto
    $linea = date("d/m/Y H:i") . " | " . $nombre . " | " . $correo .
             " | " . $asunto . " | " . $mensaje . PHP_EOL;

    file_put_contents("mensajes.txt", $linea, FILE_APPEND);

    $texto = "Gracias " . $nombre . ", tu mensaje de " . $asunto . " se registró.";
}

// Se regresa a la página con el aviso (ahora proyecto.html)
header("Location: proyecto.html?seccion=contacto&mensaje=" . urlencode($texto));
exit;
?>