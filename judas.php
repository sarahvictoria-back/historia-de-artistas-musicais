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
    <title>Judas</title>
    <link rel="stylesheet" href="assets/estilo_musica.css">
</head>

<body>
    <main class="pagina-musica">
        <?php include_once 'includes/cabecalho.php'; ?>
        <section class="topo-musica">
            <h1>JUDAS</h1>
        </section>
        <section class="conteudo-musica">
            <div class="capa-musica">
                <img src="assets/judas.png" alt="Judas - Lady Gaga">
            </div>
            <p class="texto-musica">
                Lady Gaga escreveu “Judas” para explorar metaforicamente a luta interna entre o bem e o mal,
                focando na dificuldade de perdoar a si mesma e de deixar o passado para trás. A letra utiliza
                figuras e referências bíblicas, assumindo a perspectiva de Maria Madalena, como uma alegoria
                sobre traição, vulnerabilidade e a cegueira causada por um amor destrutivo. Lançada em 2011 no
                álbum Born This Way, a faixa causou forte controvérsia com instituições religiosas por sua estética
                provocativa, mas consolidou-se como um dos grandes sucessos de sua videografia.
            </p>
        </section>
        <a href="https://youtu.be/wagn8Wrmzuc?si=Olth2VNiZn3lEpcS" target="_blank" rel="noopener noreferrer">
            <img class="play" src="assets/play.png" alt="Play">
        </a>
        <?php include_once 'includes/footer.php'; ?>
    </main>
</body>

</html>