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
    <title>Lana Del Rey</title>
    <link rel="stylesheet" href="assets/estilo_artistas.css">
</head>

<body>
    <main class="pagina-artista">
        <?php include_once 'includes/cabecalho.php'; ?>
        <section class="conteudo-artista">
            <div class="lado-esquerdo">
                <h1 class="titulo-genero-artista">POP <span>♪</span></h1>
                <div class="foto-artista">
                    <img src="assets/lana.png" alt="Lana Del Rey">
                </div>
                <a class="musica-principal" href="ride.php">
                    Veja a sua principal música...
                </a>
            </div>
            <div class="lado-direito">
                <article class="texto-artista">
                    <p>
                        Elizabeth Grant (Nova Iorque, 1985), conhecida como Lana Del Rey, é uma das cantoras e compositoras mais influentes do século XXI,
                        aclamada por sua estética cinematográfica que funde a melancolia, o glamour vintage de Hollywood e referências à cultura pop norte americana 
                        das décadas de 1950 e 1960. Após uma juventude complexa marcada pela superação da dependência do álcool em um internato e pelos estudos de filosofia e metafísica n
                        a Fordham University, ela iniciou sua trajetória artística no circuito alternativo de Nova Iorque, despontando globalmente em 2011 com o hit viral "Video Games". 
                        Seu álbum de estreia por uma grande gravadora, Born to Die (2012), quebrou recordes de vendas com hinos nostálgicos como a faixa-título e "Summertime Sadness" 
                        (cujo remix eletrônico venceu um Grammy). Lana expandiu seu prestígio crítico ao transitar pelo rock psicodélico em Ultraviolence (2014), por baladas orquestrais 
                        como "Young & Beautiful" (tema do filme O Grande Gatsby) e pelo aclamado Norman Fucking Rockwell! (2019), indicado ao Grammy de Álbum do Ano. Em sua fase recente, 
                        que abrange os intimistas Blue Banisters (2021), Did You Know That There's a Tunnel Under Ocean Blvd (2023) e seu lançamento de estúdio Stove (2026), ela se consolidou 
                        como uma prolífica poetisa e compositora literária. Nomeada "Artista da Década" pela revista Variety e requisitada como modelo por marcas globais, Lana Del Rey construiu 
                        um legado autoral indestrutível, influenciando diretamente a sonoridade e o comportamento da música pop contemporânea.
                    </p>
                </article>
            </div>
        </section>
    </main>
</body>
</html>