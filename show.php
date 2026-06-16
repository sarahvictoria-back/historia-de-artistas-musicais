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
    <title>Show das Poderosas</title>
    <link rel="stylesheet" href="assets/estilo_musica.css">
</head>

<body>
    <main class="pagina-musica">
        <?php include_once 'includes/cabecalho.php'; ?>
        <section class="topo-musica">
            <h1>Show das Poderosas</h1>
        </section>
        <section class="conteudo-musica">
            <div class="capa-musica">
                <img src="assets/show.png" alt="Show das Poderosas - Anitta">
            </div>
            <p class="texto-musica">
                Anitta escreveu "Show das Poderosas" para celebrar a autoestima, a força e a união das mulheres na pista de dança.
                A letra foca no empoderamento feminino e na autoconfiança, rebatendo a inveja com atitude e coreografias marcantes.
                Lançada em 2013, a faixa tornou-se o grande divisor de águas de sua carreira, transformando a cantora em um fenômeno pop em todo o Brasil.
            </p>
        </section>
        <a href="https://youtu.be/FGViL3CYRwg?si=4jQGLhkcYy31x0lQ" target="_blank" rel="noopener noreferrer">
            <img class="play" src="assets/play.png" alt="Play">
        </a>
        <?php include_once 'includes/footer.php'; ?>
    </main>
</body>

</html>