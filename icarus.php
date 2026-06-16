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
    <title>ÍCARUS</title>
    <link rel="stylesheet" href="assets/estilo_musica.css">
</head>

<body>
    <main class="pagina-musica">
        <?php include_once 'includes/cabecalho.php'; ?>
        <section class="topo-musica">
            <h1>ÍCARUS</h1>
        </section>
        <section class="conteudo-musica">
            <div class="capa-musica">
                <img src="assets/icarus.png" alt="Ícarus - BK">
            </div>
            <p class="texto-musica">
                BK' escreveu "Ícarus" para traçar um paralelo entre a sua trajetória na música e o famoso mito grego sobre ambição e vaidade.
                A letra reflete sobre os perigos de se deslumbrar com a fama e o sucesso, alertando que voar alto demais e esquecer as próprias
                raízes pode levar à queda. Lançada em 2022 como faixa-título de seu quarto álbum, a composição consolidou seu amadurecimento artístico e ganhou grande destaque nas plataformas de streaming.
            </p>
        </section>
        <a href="https://youtu.be/yCQucmGVAb0?si=f1AjEeObNwc1nWbT" target="_blank" rel="noopener noreferrer">
            <img class="play" src="assets/play.png" alt="Play">
        </a>
        <?php include_once 'includes/footer.php'; ?>
    </main>
</body>

</html>