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
    <title>Explorar</title>
    <link rel="stylesheet" href="assets/estilo_explorar.css">
</head>

<body>
    <main class="pagina-explorar">
        <section class="topo-explorar">
            <img class="logo-explorar" src="assets/logo.png" alt="História de Artistas">
            <h1 class="titulo-explorar">EXPLORAR <span>♪</span></h1>
        </section>
        <?php include 'includes/cabecalho.php'; ?>
        <section class="grupos-explorar">
            <div class="genero-bloco">
                <h2 class="nome-genero">POP</h2>
                <div class="lista-artistas">
                    <a href="ladygaga.php">Lady Gaga</a>
                    <a href="mj.php">Michael Jackson</a>
                    <a href="lanadelrey.php">Lana Del Rey</a>
                    <a href="anitta.php">Anitta</a>
                </div>
            </div>
            <div class="genero-bloco">
                <h2 class="nome-genero">ROCK</h2>
                <div class="lista-artistas">
                    <a href="detonautas.php">Detonautas</a>
                    <a href="guns.php">Guns N' Roses</a>
                    <a href="system.php">System of a down</a>
                    <a href="calcinha.php">Calcinha Preta</a>
                </div>
            </div>
            <div class="genero-bloco">
                <h2 class="nome-genero">RAP</h2>
                <div class="lista-artistas">
                    <a href="racionais.php">Racionais</a>
                    <a href="ebony.php">Ebony</a>
                    <a href="bk.php">Bk</a>
                    <a href="sabotage.php">Sabotage</a>
                </div>
            </div>
            <div class="genero-bloco">
                <h2 class="nome-genero">MPB</h2>
                <div class="lista-artistas">
                    <a href="jorge.php">Jorge ben jor</a>
                    <a href="djavan.php">Djavan</a>
                    <a href="maria.php">Maria Bethania</a>
                    <a href="caetano.php">Caetano Veloso</a>
                </div>
            </div>
        </section>
    </main>
</body>
</html>