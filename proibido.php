<?php
session_start();

if (!isset($_SESSION['usuario'])) {
    header('Location: login.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>É Proibido Proibir</title>
    <link rel="stylesheet" href="assets/estilo_musica.css">
</head>

<body>
    <main class="pagina-musica">
        <?php include_once 'includes/cabecalho.php'; ?>
        <section class="topo-musica">
            <h1>É PROIBIDO PROIBIR</h1>
        </section>
        <section class="conteudo-musica">
            <div class="capa-musica">
                <img src="assets/proibido.png" alt="É Proibido Proibir - Caetano Veloso">
            </div>
            <p class="texto-musica">
                Caetano Veloso escreveu "É Proibido Proibir" em 1968 como um manifesto urgente contra o autoritarismo,
                a censura e o conservadorismo, motivado pelo turbulento cenário político e cultural da época.
            </p>
        </section>
        <a href="https://youtu.be/jmUcHm1M6XE?si=jLMwEoct83vpl64H" target="_blank" rel="noopener noreferrer">
            <img class="play" src="assets/play.png" alt="Play">
        </a>
        <?php include_once 'includes/footer.php'; ?>
    </main>
</body>

</html>