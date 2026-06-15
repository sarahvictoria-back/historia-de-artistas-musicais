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
    <title>Guns N` Roses</title>
    <link rel="stylesheet" href="assets/estilo_artistas.css">
</head>

<body>
    <main class="pagina-artista">
        <?php include_once 'includes/cabecalho.php'; ?>
        <section class="conteudo-artista">
            <div class="lado-esquerdo">
                <h1 class="titulo-genero-artista">ROCK<span>♪</span></h1>
                <div class="foto-artista">
                    <img src="assets/guns.png" alt="Guns N` Roses">
                </div>
                <a class="musica-principal" href="november.php  " >
                    Veja a sua principal música...
                </a>
            </div>
            <div class="lado-direito">
                <article class="texto-artista">
                    <p>
                        O Guns N' Roses foi formado em Los Angeles em 1985 e rapidamente ganhou o título de "banda mais perigosa do mundo" 
                        devido ao comportamento rebelde de sua formação clássica, composta por Axl Rose, Slash, Duff McKagan, Izzy Stradlin e Steven Adler. 
                        O estrelato global e estrondoso veio com o álbum de estreia Appetite for Destruction (1987), impulsionado por clássicos como "Welcome to the Jungle" 
                        cujo videoclipe na MTV ajudou a catapultar as vendas do disco e "Sweet Child o' Mine". O auge continuou com os ambiciosos álbuns Use Your Illusion I e II (1991), 
                        marcados por power ballads épicas e clipes de alto orçamento como "November Rain", mas a exaustão das turnês e o abuso de drogas começaram a fraturar o grupo, culminando 
                        no fim dessa era após o polêmico disco de covers The Spaghetti Incident? (1993), que incluiu até uma faixa do criminoso Charles Manson a pedido de Axl. Com a saída da maioria dos 
                        membros principais, Axl assumiu o controle absoluto e levou 13 anos para lançar o caríssimo Chinese Democracy (2008), trazendo uma sonoridade mais voltada ao rock industrial. 
                        Contrariando todas as expectativas, Slash e Duff McKagan retornaram à banda em 2016 para a turnê Not in This Lifetime, que se tornou uma das mais lucrativas da história da música e reacendeu a f
                        orça do grupo, rendendo nos últimos anos lançamentos de faixas inéditas resgatadas e retrabalhadas, como "Perhaps" e "Atlas", reafirmando seu legado inabalável no hard rock.
                    </p>
                </article>
            </div>
        </section>
    </main>
</body>
</html>