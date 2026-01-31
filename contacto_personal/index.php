<!DOCTYPE html>
<html lang="es">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Contacto - Sergio</title>
        <link rel="stylesheet" href="css/estilos.css">
    </head>
    <body>

        <main class="wrap">

            <header class="top">
                <h1>Contáctame</h1>
                <p class="sub">Déjame un mensaje y te respondo cuando pueda</p>
            </header>

            <section class="card">
                <h2>Formulario</h2>

                <form class="form" action="action_page.php" method="post">
                    <div class="row">
                        <label for="nombre">Nombre</label>
                        <input id="nombre" name="nombre" type="text" placeholder="Tu nombre" required>
                    </div>

                    <div class="row">
                        <label for="correo">Correo</label>
                        <input id="correo" name="correo" type="email" placeholder="tucorreo@email.com" required>
                    </div>

                    <div class="row">
                        <label for="asunto">Asunto</label>
                        <input id="asunto" name="asunto" type="text" placeholder="¿De qué se trata?" required>
                    </div>

                    <div class="row">
                        <label for="mensaje">Mensaje</label>
                        <textarea id="mensaje" name="mensaje" placeholder="Escribe tu mensaje aquí..." required></textarea>
                    </div>

                    <button class="btn" type="submit">Enviar mensaje</button>
                </form>
            </section>

            <section class="card">
                <h2>Mi biografía</h2>
                <p>
                    Aquí puedes ver mi biografía de la semana anterior: 👉 
                    <a class="link" href="http://localhost/biografia_semana_1/index.php" target="_blank" rel="noopener">
                        Ir a mi biografía
                    </a>
                </p>


            </section>

            <section class="card">
                <h2>Video que me inspira</h2>
                <p class="sub2">Me ayuda a mantener la motivación</p>

                <div class="frame">
                    <iframe
                        src="https://www.youtube.com/embed/0WRjhfC2nxk?si=NRe9wJr_HtiOqdOG"
                        title="Video inspirador"
                        frameborder="0"
                        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                        allowfullscreen>
                    </iframe>
                </div>
            </section>

            <footer class="footer">
                <p>Contacto - Sergio, trabajado en localhost</p>
            </footer>

        </main>

    </body>
</html>

