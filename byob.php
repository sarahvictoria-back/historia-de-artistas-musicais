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
    <title>B.Y.O.B</title>
    <link rel="stylesheet" href="assets/estilo_musica.css">
</head>

<body>
    <main class="pagina-musica">
        <?php include_once 'includes/cabecalho.php'; ?>
        <section class="topo-musica">
            <h1>B.Y.O.B</h1>
        </section>
        <section class="conteudo-musica">
            <div class="capa-musica">
                <img src="assets/byob.png" alt="B.Y.O.B - System Of a Dowm">
            </div>
            <p class="texto-musica">
                O System of a Down escreveu "B.Y.O.B." (Bring Your Own Bombs) como um protesto contundente contra a Guerra do Iraque e o imperialismo norte-americano.
                A letra faz uma sátira ao paralelo entre festas e guerras, denunciando o recrutamento militar que utiliza as classes sociais mais vulneráveis na linha de frente.
                Vencedora do Grammy, a canção imortalizou o questionamento crítico da banda sobre o motivo de os governantes nunca irem pessoalmente para os campos de batalha.
            </p>
        </section>
        <a href="https://youtu.be/zUzd9KyIDrM?si=TcOmBA2fC28IAnAd" target="_blank" rel="noopener noreferrer">
            <img class="play" src="assets/play.png" alt="Play">
        </a>
        <?php include_once 'includes/footer.php'; ?>
    </main>
</body>

</html>