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
    <title>Billie Jean</title>
    <link rel="stylesheet" href="assets/estilo_musica.css">
</head>

<body>
    <main class="pagina-musica">
        <?php include_once 'includes/cabecalho.php'; ?>
        <section class="topo-musica">
            <h1>BILIIE JEAN</h1>
        </section>
        <section class="conteudo-musica">
            <div class="capa-musica">
                <img src="assets/billie.png" alt="Billie Jean - Michael Jackson">
            </div>
            <p class="texto-musica">
                Michael Jackson escreveu "Billie Jean" com base em suas experiências reais com as chamadas groupies, retratando a paranoia e a pressão enfrentadas por artistas diante de fãs obcecadas.
                A letra narra a história de uma mulher que afirma falsamente que o protagonista é o pai de seu filho, trazendo um alerta sobre como mentiras podem se transformar em verdades.
                Musicalmente inovadora e com uma linha de baixo marcante, a canção fez história ao quebrar barreiras raciais e abrir espaço para artistas negros nos canais de videoclipes.
            </p>
        </section>
        <a href="https://youtu.be/Zi_XLOBDo_Y?si=KUr7ObzYydw5iQfb" target="_blank" rel="noopener noreferrer">
            <img class="play" src="assets/play.png" alt="Play">
        </a>
        <?php include_once 'includes/footer.php'; ?>
    </main>
</body>
</html>