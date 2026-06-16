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
    <title>DIÁRIO DE UM DETENTO</title>
    <link rel="stylesheet" href="assets/estilo_musica.css">
</head>

<body>
    <main class="pagina-musica">
        <?php include_once 'includes/cabecalho.php'; ?>
        <section class="topo-musica">
            <h1>DIÁRIO DE UM DETENTO</h1>
        </section>
        <section class="conteudo-musica">
            <div class="capa-musica">
                <img src="assets/diario.png" alt="Diário de Um Detento - Racionais">
            </div>
            <p class="texto-musica">
                O Racionais MC's compôs "Diário de um Detento" para denunciar a brutalidade do sistema carcerário brasileiro,
                baseando-se nas anotações de Jocenir, ex-detento do extinto presídio do Carandiru. A letra narra de forma crua a tensão,
                a desumanização e o cotidiano sufocante dos prisioneiros, servindo como um prenúncio do trágico massacre ocorrido em 1992.
                Lançada em 1997 no álbum Sobrevivendo no Inferno, a faixa tornou-se um marco do rap nacional ao dar voz aos marginalizados e expor as fraturas sociais do país.
            </p>
        </section>
        <a href="https://youtu.be/dGFxdmuDA4A?si=al0coIQ4MRgFidXC" target="_blank" rel="noopener noreferrer">
            <img class="play" src="assets/play.png" alt="Play">
        </a>
        <?php include_once 'includes/footer.php'; ?>
    </main>
</body>

</html>