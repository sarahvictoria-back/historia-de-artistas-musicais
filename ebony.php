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
    <title>Ebony</title>
    <link rel="stylesheet" href="assets/estilo_artistas.css">
</head>

<body>
    <main class="pagina-artista">
        <?php include_once 'includes/cabecalho.php'; ?>
        <section class="conteudo-artista">
            <div class="lado-esquerdo">
                <h1 class="titulo-genero-artista">RAP<span>♪</span></h1>
                <div class="foto-artista">
                    <img src="assets/ebony.png" alt="Ebony">
                </div>
                <a class="musica-principal" href="espero.php">
                    Veja a sua principal música...
                </a>
            </div>
            <div class="lado-direito">
                <article class="texto-artista">
                    <p>
                        Milena Pinto de Oliveira (Queimados, 2000), conhecida como Ebony, é uma das vozes mais potentes e inovadoras do trap e do rap nacional,
                        destacando-se por sua autonomia criativa e representatividade. Iniciou sua trajetória de forma independente em 2019 no SoundCloud e, no mesmo ano,
                        foi a única mulher a vencer o Prêmio Genius de Artista Revelação. Após lançar o EP Condessa (2020) e o álbum Visão Periférica (2021), ela alcançou
                        consagração crítica com o disco Terapia (2023), eleito um dos melhores álbuns do ano pela APCA devido ao seu humor ácido para discutir saúde mental e vivências periféricas.
                        No mesmo período, Ebony gerou grande impacto social com a faixa viral "Espero Que Entendam", criticando abertamente o machismo estrutural e a falta de espaço para as mulheres no hip-hop.
                        Consolidando sua presença internacional, lançou o álbum KM2 (2025) e fez história como a primeira artista brasileira a se apresentar no prestigiado canal americano From The Block, em Nova York,
                        com o single "Dona de Casa". Atualmente residindo em São Paulo e conciliando a música com o teatro, a artista se consolida como um símbolo de vanguarda e resistência na música urbana.
                    </p>
                </article>
            </div>
        </section>
        <?php include_once 'includes/footer.php'; ?>
    </main>
</body>

</html>