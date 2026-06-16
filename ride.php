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
    <title>Ride</title>
    <link rel="stylesheet" href="assets/estilo_musica.css">
</head>

<body>
    <main class="pagina-musica">
        <?php include_once 'includes/cabecalho.php'; ?>
        <section class="topo-musica">
            <h1>RIDE</h1>
        </section>
        <section class="conteudo-musica">
            <div class="capa-musica">
                <img src="assets/ride.png" alt="Ride - Lana Del Rey">
            </div>
            <p class="texto-musica">
                Lana Del Rey escreveu "Ride" para expressar sua busca por liberdade e autodescoberta através do isolamento nas estradas norte-americanas.
                A letra aborda a necessidade de fugir de traumas internos e pressões sociais, encontrando refúgio e aceitação em uma jornada sem destino fixo.
                Lançada em 2012 no EP Paradise, a música tornou-se um dos marcos de sua carreira, acompanhada por um aclamado monólogo cinematográfico em seu videoclipe.
            </p>
        </section>
        <a href="https://youtu.be/Py_-3di1yx0?si=GjD9_zsUuRS4dU71" target="_blank" rel="noopener noreferrer">
            <img class="play" src="assets/play.png" alt="Play">
        </a>
        <?php include_once 'includes/footer.php'; ?>
    </main>
</body>

</html>