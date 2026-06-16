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
    <title>Carcará</title>
    <link rel="stylesheet" href="assets/estilo_musica.css">
</head>

<body>
    <main class="pagina-musica">
        <?php include_once 'includes/cabecalho.php'; ?>
        <section class="topo-musica">
            <h1>CARCARÁ</h1>
        </section>
        <section class="conteudo-musica">
            <div class="capa-musica">
                <img src="assets/carcara.png" alt="Carcará - Maria Bethânia">
            </div>
            <p class="texto-musica">
                A canção "Carcará" interpretada por Maria Bethânia tinha com um propósito muito claro: denunciar a miséria,
                a fome e as condições extremas de sobrevivência causadas pelas secas no sertão nordestino.
            </p>
        </section>
        <a href="https://youtu.be/RryUj5FKnwI?si=PDRWGzT4UOcc1QAn" target="_blank" rel="noopener noreferrer">
            <img class="play" src="assets/play.png" alt="Play">
        </a>
        <?php include_once 'includes/footer.php'; ?>
    </main>
</body>

</html>