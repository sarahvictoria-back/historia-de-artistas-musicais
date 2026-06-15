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
    <title>Michael Jackson</title>
    <link rel="stylesheet" href="assets/estilo_artistas.css">
</head>

<body>
    <main class="pagina-artista">
        <?php include_once 'includes/cabecalho.php'; ?>
        <section class="conteudo-artista">
            <div class="lado-esquerdo">
                <h1 class="titulo-genero-artista">POP <span>♪</span></h1>
                <div class="foto-artista">
                    <img src="assets/mj.png" alt="Michael Jackson">
                </div>
                <a class="musica-principal" href="billie.php">
                    Veja a sua principal música...
                </a>
            </div>
            <div class="lado-direito">
                <article class="texto-artista">
                    <p>
                        Michael Jackson (1958–2009) foi o "Rei do Pop" e uma das figuras culturais mais importantes do século XX,
                        consagrado por revolucionar a música, a dança e a indústria dos videoclipes ao longo de quatro décadas de carreira.
                        Alçado ao estrelato na infância como vocalista do grupo The Jackson 5, ele superou uma criação marcada por rígidos abusos
                        paternos para se consolidar como um fenômeno solo global com o divisor de águas Off the Wall (1979) e o lendário Thriller (1982)
                        — que permanece como o álbum mais vendido de todos os tempos. Sua obra quebrou barreiras raciais históricas na televisão com clipes cinematográficos
                        como "Billie Jean", "Beat It" e "Thriller", além de popularizar movimentos de dança icônicos como o moonwalk.
                        Nos anos seguintes, Jackson expandiu seu domínio criativo e comercial com os álbuns Bad (1987) e Dangerous
                        (1991), cujas faixas abordavam desde narrativas dramáticas em "Smooth Criminal" até manifestos humanitários e sociais em "Man in the Mirror", 
                        "Black or White" e "They Don't Care About Us". Paralelamente ao sucesso, sua vida pessoal tornou-se alvo de intensas controvérsias devido a mudanças
                        radicais em sua aparência causadas pelo vitiligo, a um estilo de vida recluso e a graves acusações públicas das quais foi absolvido em julgamento. 
                        Reconhecido pelo Guinness como o maior filantropo do meio artístico por ter doado mais de 500 milhões de dólares para caridade e fundado a Heal the World Foundation, 
                        Michael Jackson faleceu em 2009 devido a uma overdose de anestésicos, deixando um legado estrutural inabalável que moldou os padrões da música pop contemporânea.
                    </p>    
                </article>
            </div>
        </section>
    </main>
</body>

</html>