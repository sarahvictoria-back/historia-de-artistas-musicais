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
    <title>Detonautas</title>
    <link rel="stylesheet" href="assets/estilo_artistas.css">
</head>

<body>
    <main class="pagina-artista">
        <?php include_once 'includes/cabecalho.php'; ?>
        <section class="conteudo-artista">
            <div class="lado-esquerdo">
                <h1 class="titulo-genero-artista">ROCK<span>♪</span></h1>
                <div class="foto-artista">
                    <img src="assets/detonautas.png" alt="Detonautas">
                </div>
                <a class="musica-principal" href="sol.php">
                    Veja a sua principal música...
                </a>
            </div>
            <div class="lado-direito">
                <article class="texto-artista">
                    <p>
                        Formada no Rio de Janeiro em 1997 a partir de um encontro em uma sala de bate-papo do UOL entre Tico Santa Cruz e Tchello, 
                        a banda Detonautas (junção de "detonadores" e "internautas") despontou nacionalmente em 2002 com sucessos como "Outro Lugar" e 
                        "Quando o Sol Se For", após abrirem os shows do Red Hot Chili Peppers. A trajetória do grupo foi profundamente abalada pelo assassinato do 
                        guitarrista Rodrigo Netto em 2006, uma tragédia que levou a banda a compor letras mais confessionais, lidando com o luto, e a adotar uma postura 
                        social muito mais engajada. Com o tempo, assumiram a independência na carreira tornando-se a primeira banda independente a tocar no Palco Mundo do 
                        Rock in Rio (2011) e intensificaram seu ativismo político. Durante a pandemia, lançaram o "Álbum Laranja" (2021), focado em críticas sociais frontais, 
                        negacionismo e sátiras políticas através de faixas virais como "Micheque", "Kit Gay" e "Roqueiro Reaça". Mantendo sua relevância no cenário nacional com shows 
                        aclamados em festivais como Lollapalooza e The Town, o grupo celebrou recentemente sua trajetória de hits e resistência com o elogiado projeto "Detonautas 20 Anos - Acústico".
                    </p>
                </article>
            </div>
        </section>
    </main>
</body>
</html>