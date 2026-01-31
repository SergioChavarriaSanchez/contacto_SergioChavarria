<?php
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: contacto.php");
    exit;
}

$nombre = htmlspecialchars(trim($_POST["nombre"] ?? ""));
$correo = htmlspecialchars(trim($_POST["correo"] ?? ""));
$asunto = htmlspecialchars(trim($_POST["asunto"] ?? ""));
$mensaje = htmlspecialchars(trim($_POST["mensaje"] ?? ""));
?>
<!DOCTYPE html>
<html lang="es">
    <head>
        <meta charset="UTF-8">
        <title>Mensaje enviado</title>
        <link rel="stylesheet" href="css/estilos.css">
    </head>
    <body>

        <main class="wrap">
            <section class="card">
                <h1>Mensaje recibido</h1>

                <p>
                    Gracias <strong><?php echo $nombre; ?></strong>, hemos recibido tu mensaje correctamente.
                </p>

                <p>
                    Te responderemos al correo:
                    <strong><?php echo $correo; ?></strong>
                </p>

                <hr>

                <p>
                    <strong>Asunto:</strong><br>
                    <?php echo $asunto; ?>
                </p>

                <p>
                    <strong>Tu mensaje:</strong><br>
                    <?php echo nl2br($mensaje); ?>
                </p>

                <a class="link" href="index.php">Volver al formulario</a>
            </section>
        </main>

    </body>
</html>

