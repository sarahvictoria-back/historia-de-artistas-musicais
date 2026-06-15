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
    <title>Lady Gaga</title>
    <link rel="stylesheet" href="assets/estilo_artistas.css">
</head>

<body>
    <main class="pagina-artista">
        <?php include_once 'includes/cabecalho.php'; ?>
        <section class="conteudo-artista">
            <div class="lado-esquerdo">
                <h1 class="titulo-genero-artista">POP <span>♪</span></h1>
                <div class="foto-artista">
                    <img src="assets/ladygaga.png" alt="Lady Gaga">
                </div>
                <a class="musica-principal" href="judas.php" >
                    Veja a sua principal música...
                </a>
            </div>
            <div class="lado-direito">
                <article class="texto-artista">
                    <p>
                        Stefani Germanotta (Nova Iorque, 1986), conhecida mundialmente como Lady Gaga, é uma das artistas
                        mais completas e influentes da cultura pop global, consagrada por sua potência vocal como contralto,
                        estética extravagante e reinvenção constante. Após iniciar sua carreira no cenário de rock alternativo
                        e trabalhar como compositora nos bastidores, ela estourou mundialmente com o álbum de estreia The Fame
                        (2008) e o EP The Fame Monster (2009), que dominaram as paradas com os hits Just Dance, Poker Face e
                        Bad Romance. Ao longo de sua trajetória musical, transitou com maestria pelo electropop e hinos de
                        autoaceitação com o histórico Born This Way (2011), flertou com o jazz em parcerias aclamadas com Tony
                        Bennett e explorou sonoridades acústicas em Joanne (2016), retornando às suas raízes dançantes nos
                        recentes álbuns Chromatica (2020) e Mayhem (2025).
                        No cinema e na televisão, consolidou-se como uma atriz premiada, estrelando a minissérie American
                        Horror Story: Hotel e rendendo um Globo de Ouro, além dos filmes A Star Is Born (2018), cuja trilha
                        sonora gerou o fenômeno Shallow e a fez vencer o Oscar de melhor canção original, House of Gucci
                        (2021) e Joker: Folie à Deux (2024). Com mais de 170 milhões de cópias vendidas e detentora de
                        prêmios Grammy, Gaga também se destaca por seu impacto filantrópico e ativismo pioneiro em prol da
                        comunidade LGBTQ+ e da saúde mental por meio de sua fundação, a Born This Way Foundation.
                    </p>
                </article>
            </div>
        </section>
    </main>
</body>
</html>