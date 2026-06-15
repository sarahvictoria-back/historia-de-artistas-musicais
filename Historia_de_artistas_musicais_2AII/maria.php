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
    <title>Maria Bethânia</title>
    <link rel="stylesheet" href="assets/estilo_artistas.css">
</head>

<body>
    <main class="pagina-artista">
        <?php include_once 'includes/cabecalho.php'; ?>
        <section class="conteudo-artista">
            <div class="lado-esquerdo">
                <h1 class="titulo-genero-artista">MPB<span>♪</span></h1>
                <div class="foto-artista">
                    <img src="assets/maria.png" alt="Maria Bethânia">
                </div>
                <a class="musica-principal" href="carcara.php">
                    Veja a sua principal música...
                </a>
            </div>
            <div class="lado-direito">
                <article class="texto-artista">
                    <p>
                        Maria Bethânia (1946, Santo Amaro - BA), conhecida como a "Abelha Rainha da MPB", é uma das maiores vozes da história do Brasil, 
                        com mais de 26 milhões de discos vendidos. Irmã de Caetano Veloso, despontou nacionalmente em 1965 no espetáculo Opinião, onde a força da canção de protesto 
                        "Carcará" a transformou em estrela. Ao longo de sua carreira, integrou os icônicos Doces Bárbaros (1976) e quebrou recordes com o álbum Álibi (1978), 
                        tornando-se a primeira mulher no país a vender mais de 1 milhão de cópias. Seu repertório é marcado pela dramaticidade e por grandes sucessos comerciais, 
                        como o aclamado disco tributo a Roberto Carlos (1993), além de canções que refletem seu forte sincretismo religioso entre o catolicismo e o Candomblé. 
                        Discreta em sua vida pessoal — é casada com a estilista Gilda Midani e optou por não ter filhos para dedicar-se integralmente à arte, Bethânia acumula 
                        honrarias como a imortalidade na Academia de Letras da Bahia e o campeonato da Mangueira (2016). Recentemente (2024–2026), 
                        consagrou ainda mais seu legado com uma monumental turnê ao lado de Caetano, que além de arrastar multidões, rendeu aos irmãos um prêmio Grammy de Melhor Álbum de Música Global.
                    </p>
                </article>
            </div>
        </section>
    </main>
</body>
</html>