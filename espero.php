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
    <title>ESPERO QUE ENTENDAM</title>
    <link rel="stylesheet" href="assets/estilo_musica.css">
</head>

<body>
    <main class="pagina-musica">
        <?php include_once 'includes/cabecalho.php'; ?>
        <section class="topo-musica">
            <h1>ESPERO QUE ENTENDAM</h1>
        </section>
        <section class="conteudo-musica">
            <div class="capa-musica">
                <img src="assets/espero.png" alt="Espero que Entendam - Ebony">
            </div>
            <p class="texto-musica">
                Ebony escreveu "Espero Que Entendam" como um desabafo contundente para expor o machismo e
                a falta de espaço para as mulheres na cena do rap nacional. A letra utiliza rimas afiadas e
                ironia para questionar por que os homens do gênero recebem mais destaque mesmo entregando composições repetitivas.
                Lançada em 2023, a faixa gerou grande repercussão e debates na internet, consolidando a artista como um símbolo de autenticidade e crítica social no trap.
            </p>
        </section>
        <a href="https://youtu.be/P6mNggaNaTA?si=yhvSUTkX_SFKe06M" target="_blank" rel="noopener noreferrer">
            <img class="play" src="assets/play.png" alt="Play">
        </a>
        <?php include_once 'includes/footer.php'; ?>
    </main>
</body>

</html>