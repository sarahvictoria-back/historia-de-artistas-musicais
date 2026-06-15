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
    <title>Anitta</title>
    <link rel="stylesheet" href="assets/estilo_artistas.css">
</head>

<body>
    <main class="pagina-artista">
        <?php include_once 'includes/cabecalho.php'; ?>
        <section class="conteudo-artista">
            <div class="lado-esquerdo">
                <h1 class="titulo-genero-artista">POP <span>♪</span></h1>
                <div class="foto-artista">
                    <img src="assets/anitta.png" alt="Anitta">
                </div>
                <a class="musica-principal" href="show.php">
                    Veja a sua principal música...
                </a>
            </div>
            <div class="lado-direito">
                <article class="texto-artista">
                    <p>
                        Larissa de Macedo Machado (Rio de Janeiro, 1993), conhecida mundialmente como Anitta, é uma cantora, compositora, 
                        atriz e empresária, frequentemente apontada como a "Rainha do pop brasileiro" e a principal expoente internacional do funk 
                        e do pop nacional contemporâneo. Criada em Honório Gurgel, formou-se técnica em administração, conhecimento que utiliza diretamente 
                        na gestão estratégica de sua carreira através de sua empresa, a Rodamoinho. Explodiu nacionalmente em 2013 com o megahit "Show das Poderosas", 
                        consolidando sua identidade de empoderamento e forte apelo visual no aclamado álbum Bang! (2015). Focada na internacionalização, lançou o projeto 
                        trilíngue Checkmate (2017), emplacando sucessos globais como o reggaeton "Downtown" (com J Balvin) e o funk "Vai Malandra", gravado no Vidigal para 
                        celebrar a estética real das favelas brasileiras. O ápice de sua projeção mundial ocorreu com o disco Versions of Me (2022) e o single espanhol "Envolver", 
                        que a transformou na primeira artista solo latino-americana a alcançar o topo do ranking global do Spotify, feito que lhe rendeu menções no Guinness World Records e 
                        vitórias inéditas no MTV Video Music Awards (VMA) e no American Music Awards (AMA). Com indicações ao prêmio Grammy por álbuns como Funk Generation (2024), Anitta 
                        consolidou um legado histórico ao abrir portas para a cultura urbana brasileira no mercado fonográfico global, sendo listada pela Forbes entre as personalidades mais influentes do mundo.
                    </p>
                </article>
            </div>
        </section>
    </main>
</body>
</html>