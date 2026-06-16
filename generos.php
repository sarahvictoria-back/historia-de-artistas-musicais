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
    <title>Gêneros Musicais</title>
    <link rel="stylesheet" href="assets/estilo_genero.css">
    <link rel="stylesheet" href="assets/estilo_index.css">
</head>

<body>
    <main class="pagina-generos">
        <section class="topo-generos">
            <img class="logo-generos" src="assets/logo.png" alt="História de Artistas">
            <h1 class="titulo-generos">Gêneros Musicais</h1>
            <div class="menu-generos"></div>
            <?php include 'includes/cabecalho.php'; ?>
        </section>
        <section class="lista-generos">
            <div class="card-genero">
                <img src="assets/pop.png" alt="Pop">
                <p class="botao-genero" href="#">POP <span>✰</span></p>
            </div>
            <div class="card-genero">
                <img src="assets/rock.png" alt="Rock">
                <p class="botao-genero" href="#">ROCK <span>✰</span></p>
            </div>
            <div class="card-genero">
                <img src="assets/mpb.png" alt="MPB">
                <p class="botao-genero" href="#">MPB <span>✰</span></p>
            </div>
            <div class="card-genero">
                <img src="assets/rap.png" alt="Rap">
                <p class="botao-genero" href="#">RAP <span>✰</span></p>
            </div>
            <a class="texto-generos" href="explorar.php">Conheça os cantores de cada gênero...</a>
        </section>
        <?php include_once 'includes/footer.php'; ?>
    </main>
</body>

</html>