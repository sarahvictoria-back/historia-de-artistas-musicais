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
    <title>November Rain</title>
    <link rel="stylesheet" href="assets/estilo_musica.css">
</head>

<body>
    <main class="pagina-musica">
        <?php include_once 'includes/cabecalho.php'; ?>
        <section class="topo-musica">
            <h1>November Rain</h1>
        </section>
        <section class="conteudo-musica">
            <div class="capa-musica">
                <img src="assets/november.png" alt="November Rain - Guns N` Roses">
            </div>
            <p class="texto-musica">
                Axl Rose compôs "November Rain" para expressar a dor e o luto do fim de um relacionamento, baseando-se no conto trágico
                "Without You", do escritor Del James. A letra utiliza a chuva fria e passageira de novembro como uma metáfora para o sofrimento,
                trazendo a mensagem de esperança de que "nada dura para sempre". Lançada em 1991, a épica power ballad tornou-se monumental na história do rock
                graças aos seus arranjos orquestrais, solos inesquecíveis e um videoclipe cinematográfico.
            </p>
        </section>
        <a href="https://youtu.be/8SbUC-UaAxE?si=ePKbD41U8UqjjG04" target="_blank" rel="noopener noreferrer">
            <img class="play" src="assets/play.png" alt="Play">
        </a>
        <?php include_once 'includes/footer.php'; ?>
    </main>
</body>

</html>