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
    <title>Quando o Sol se For</title>
    <link rel="stylesheet" href="assets/estilo_musica.css">
</head>

<body>
    <main class="pagina-musica">
        <?php include_once 'includes/cabecalho.php'; ?>
        <section class="topo-musica">
            <h1>Quando o Sol se For</h1>
        </section>
        <section class="conteudo-musica">
            <div class="capa-musica">
                <img src="assets/sol.png" alt="Quando o Sol se For - Detonautas">
            </div>
            <p class="texto-musica">
                Tico Santa Cruz compôs "Quando o Sol Se For" para retratar a urgência, a distância e a intensidade das paixões na juventude.
                A letra expressa o desejo de eternizar o tempo a dois, aproveitando cada segundo ao lado de quem se ama antes que o dia acabe. Lançada em 2002,
                a faixa capturou perfeitamente o romantismo adolescente da época e catapultou a banda ao estrelato nacional.
            </p>
        </section>
        <a href="https://youtu.be/9s3o85FqiVA?si=-lx2KRtnpEU0rdg4" target="_blank" rel="noopener noreferrer">
            <img class="play" src="assets/play.png" alt="Play">
        </a>
        <?php include_once 'includes/footer.php'; ?>
    </main>
</body>

</html>