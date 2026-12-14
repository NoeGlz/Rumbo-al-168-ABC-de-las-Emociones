<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>El ABC de las emociones | Rumbo al 168</title>
    <link rel="stylesheet" href="css/estilos.css">
    <script src="javascript/idioma.js" defer></script>
</head>
<body>
    <header>
        <div>
        <a href="index.php" class="hda marca-institucional">
            <img src="src/logoCbtis168_top.png" alt="" class="cbtis168">
            <span>Rumbo al 168</span>
        </a>
        <a href="aprender.php" class="hda" data-i18n="learn">Aprender</a>
        <a href="formulario.php" class="hda" data-i18n="emotionalTest">Test Emocional</a>
        <a href="resultados.php" class="hda" data-i18n="testResults">Resultados Test Emocional</a>
        <a href="consejos.php" class="hda" data-i18n="tips">Consejos</a>
        <button type="button" class="language-toggle" aria-label="Cambiar idioma a inglés">English</button>
        </div>
    </header>

    <main class="pagina-libro">
        <section class="encabezado-libro">
            <span class="etiqueta-libro">Lectura recomendada</span>
            <h1>El ABC de las emociones</h1>
            <p>Orientaciones para comprender lo que sentimos y saber cuándo pedir ayuda.</p>
            <a href="index.php" class="volver-inicio">Volver al inicio</a>
        </section>

        <section class="visor-libro" aria-label="Documento El ABC de las emociones">
            <div class="barra-visor">
                <h2>Lee el cuadernillo</h2>
                <a href="src/orientaciones-para-las-y-los-jovenes.pdf" target="_blank" rel="noopener">
                    Abrir PDF en otra pestaña
                </a>
            </div>
            <embed
                src="src/orientaciones-para-las-y-los-jovenes.pdf"
                type="application/pdf"
                class="pdf"
                title="Cuadernillo El ABC de las emociones"
            >
            <p class="ayuda-visor">
                Si el documento no aparece, puedes
                <a href="src/orientaciones-para-las-y-los-jovenes.pdf" target="_blank" rel="noopener">abrir el PDF aquí</a>.
            </p>
        </section>
    </main>
</body>
</html>