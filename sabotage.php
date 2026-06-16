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
    <title>Sabotage</title>
    <link rel="stylesheet" href="assets/estilo_artistas.css">
</head>

<body>
    <main class="pagina-artista">
        <?php include_once 'includes/cabecalho.php'; ?>
        <section class="conteudo-artista">
            <div class="lado-esquerdo">
                <h1 class="titulo-genero-artista">RAP<span>♪</span></h1>
                <div class="foto-artista">
                    <img src="assets/sabotage.png" alt="Sabotage">
                </div>
                <a class="musica-principal" href="rap.php">
                    Veja a sua principal música...
                </a>
            </div>
            <div class="lado-direito">
                <article class="texto-artista">
                    <p>
                        Mauro Mateus dos Santos (1973–2003), o Sabotage, foi um rapper, compositor e ator paulistano, consagrado como uma das vozes mais geniais e
                        influentes da cultura hip-hop no Brasil. Criado na Favela do Canão, ele transformou suas vivências no crime em crônicas poéticas de sobrevivência urbana,
                        despontando no rap após colaborar com o grupo RZO e lançar o histórico álbum Rap é Compromisso! (2000), cuja faixa-título definia a música como um instrumento de responsabilidade social.
                        Sabotage revolucionou a estética do gênero ao aliar rimas ágeis e inovadoras a temas de dignidade e resiliência periférica, visíveis em clássicos como "Um Bom Lugar". Seu talento multifacetado o
                        levou ao cinema nacional, onde atuou e serviu como consultor de cultura de rua nos aclamados filmes O Invasor (2002) — moldando a atuação de Paulo Miklos — e Carandiru (2003), no papel de Fuinha.
                        No auge de sua transição artística, o "Maestro do Canão" foi tragicamente assassinado em janeiro de 2003. Reconhecido póstumamente em premiações como o festival Hutúz e celebrado em lançamentos como o álbum Sabotage (2016),
                        ele permanece como um símbolo de resistência e patrimônio estético do pensamento social periférico brasileiro.
                    </p>
                </article>
            </div>
        </section>
        <?php include_once 'includes/footer.php'; ?>
    </main>
</body>

</html>