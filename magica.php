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
    <title>Mágica</title>
    <link rel="stylesheet" href="assets/estilo_musica.css">
</head>

<body>
    <main class="pagina-musica">
        <?php include_once 'includes/cabecalho.php'; ?>
        <section class="topo-musica">
            <h1>Mágica</h1>
        </section>
        <section class="conteudo-musica">
            <div class="capa-musica">
                <img src="assets/magica.png" alt="Mágica - Calcinha Preta">
            </div>
            <p class="texto-musica">
                A Calcinha Preta gravou "Mágica" para retratar o encantamento e o poder de sedução de uma paixão avassaladora,
                descrita na letra como um feitiço irresistível. Lançada em 2004, a canção utiliza arranjos marcantes de guitarra
                solo para intensificar o clima romântico e dramático do reencontro de um casal. A faixa tornou-se um dos grandes clássicos da banda,
                batizando o aclamado Show Histórico em Belém, que vendeu mais de 1,6 milhão de cópias.
            </p>
        </section>
        <a href="https://youtu.be/CwbKpOCBLZ8?si=6geUkR6zpotSDTMX" target="_blank" rel="noopener noreferrer">
            <img class="play" src="assets/play.png" alt="Play">
        </a>
        <?php include_once 'includes/footer.php'; ?>
    </main>
</body>

</html>