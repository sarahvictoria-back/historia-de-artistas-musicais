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
    <title>Rap é Compromisso </title>
    <link rel="stylesheet" href="assets/estilo_musica.css">
</head>

<body>
    <main class="pagina-musica">
        <?php include_once 'includes/cabecalho.php'; ?>
        <section class="topo-musica">
            <h1>RAP É COMPROMISSO</h1>
        </section>
        <section class="conteudo-musica">
            <div class="capa-musica">
                <img src="assets/rap_sabotage.png" alt="Rap é Compromisso - Sabotage">
            </div>
            <p class="texto-musica">
                faixa, que conta com a participação da cantora Negra Li, dá nome ao icônico e único álbum de estúdio lançado em vida pelo rapper Sabotage.
                O trecho final da letra resume perfeitamente a mensagem citada no texto: "O Rap é compromisso, não é viagem." Essa frase tornou-se um dos lemas mais célebres,
                respeitados e definitivos da história do hip-hop nacional, reforçando que o gênero deve ser tratado com responsabilidade social e postura.
            </p>
        </section>
        <a href="https://youtu.be/rC9vmpQRR40?si=5prBntVOlVKR4c-v" target="_blank" rel="noopener noreferrer">
            <img class="play" src="assets/play.png" alt="Play">
        </a>
        <?php include_once 'includes/footer.php'; ?>
    </main>
</body>

</html>