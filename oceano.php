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
    <title>Oceano</title>
    <link rel="stylesheet" href="assets/estilo_musica.css">
</head>

<body>
    <main class="pagina-musica">
        <?php include_once 'includes/cabecalho.php'; ?>
        <section class="topo-musica">
            <h1>OCEANO</h1>
        </section>
        <section class="conteudo-musica">
            <div class="capa-musica">
                <img src="assets/oceano.png" alt="Oceano - Djavan">
            </div>
            <p class="texto-musica">
                Djavan compôs "Oceano" para traduzir a imensidão e a imprevisibilidade de um amor arrebatador.
                A letra usa a vastidão do mar como metáfora para ilustrar a dor da saudade e a vulnerabilidade da paixão.
                Impulsionada pela novela Top Model (1989), a balada consagrou se como o seu maior clássico romântico.
            </p>
        </section>
        <a href="https://youtu.be/P-lxOj0XpEE?si=wLzF6vOv5_iUqQQR" target="_blank" rel="noopener noreferrer">
            <img class="play" src="assets/play.png" alt="Play">
        </a>
        <?php include_once 'includes/footer.php'; ?>
    </main>
</body>

</html>