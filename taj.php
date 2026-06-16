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
    <title>Taj Mahal</title>
    <link rel="stylesheet" href="assets/estilo_musica.css">
</head>

<body>
    <main class="pagina-musica">
        <?php include_once 'includes/cabecalho.php'; ?>
        <section class="topo-musica">
            <h1>TAJ MAHAL</h1>
        </section>
        <section class="conteudo-musica">
            <div class="capa-musica">
                <img src="assets/taj.png" alt="Taj Mahal - Jorge Ben Jor">
            </div>
            <p class="texto-musica">
                Jorge Ben Jor compôs "Taj Mahal" para homenagear a famosa e trágica história de amor do imperador
                indiano Shah Jahan pela princesa Mumtaz Mahal. A letra exalta a construção do icônico monumento de mármore,
                erguido como uma grandiosa e eterna prova de devoção à sua esposa falecida. Lançada em 1976, a faixa transformou
                esse épico romance asiático em um samba-rock de suingue tão contagiante que acabou plagiada mundialmente.
            </p>
        </section>
        <a href="https://youtu.be/rfrpOhC6858?si=lH1Av0Bk_VLRQSya" target="_blank" rel="noopener noreferrer">
            <img class="play" src="assets/play.png" alt="Play">
        </a>
        <?php include_once 'includes/footer.php'; ?>
    </main>
</body>

</html>