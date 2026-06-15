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
    <title>Calcinha Preta</title>
    <link rel="stylesheet" href="assets/estilo_artistas.css">
</head>

<body>
    <main class="pagina-artista">
        <?php include_once 'includes/cabecalho.php'; ?>
        <section class="conteudo-artista">
            <div class="lado-esquerdo">
                <h1 class="titulo-genero-artista">ROCK<span>♪</span></h1>
                <div class="foto-artista">
                    <img src="assets/calcinha.png" alt="Calcinha">
                </div>
                <a class="musica-principal" href="magica.php" >
                    Veja a sua principal música...
                </a>
            </div>
            <div class="lado-direito">
                <article class="texto-artista">
                    <p>
                        Fundada em Aracaju em 1995 pelo produtor Gilton Andrade, a banda Calcinha Preta revolucionou o forró eletrônico ao introduzir a guitarra 
                        solo como elemento principal no lugar da sanfona, apostando em shows grandiosos e no romantismo de suas letras. O grupo ganhou projeção nacional 
                        imediata no final dos anos 1990 com sucessos como "Onde o Sonho Mora" e se consolidou como um fenômeno de vendas nos anos 2000, eternizando álbuns 
                        marcantes como o Show Histórico em Belém, que vendeu mais de 1,6 milhão de cópias. A discografia do conjunto é famosa por criar versões em português de clássicos internacionais, 
                        como "Hoje à Noite" (da banda Heart), além de hinos dedicados aos próprios integrantes, como a canção "Paulinha". O ápice de sua popularidade nacional veio em 2009 com a faixa 
                        "Você Não Vale Nada", tema da novela Caminho das Índias, que rendeu premiações de prestígio e uma apresentação histórica ao lado de Roberto Carlos. Apesar de passar por constantes 
                        reformulações de elenco e enfrentar a trágica perda da icônica vocalista Paulinha Abelha em 2022, o grupo mantém um legado ativo e de massa; recentemente, celebrou sua história na grandiosa turnê Atemporal 
                        (2023–2025), arrastando multidões em shows modernos pelo Brasil com sua nova formação liderada por Daniel Diau, Bell Oliver, O'hara Ravick, Mika Rodrigues e Marlus Viana.
                    </p>
                </article>
            </div>
        </section>
    </main>
</body>
</html>