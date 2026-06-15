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
    <title>System Of a Down</title>
    <link rel="stylesheet" href="assets/estilo_artistas.css">
</head>

<body>
    <main class="pagina-artista">
        <?php include_once 'includes/cabecalho.php'; ?>
        <section class="conteudo-artista">
            <div class="lado-esquerdo">
                <h1 class="titulo-genero-artista">ROCK<span>♪</span></h1>
                <div class="foto-artista">
                    <img src="assets/system.png" alt="System Of a Down">
                </div>
                <a class="musica-principal" href="byob.php" >
                    Veja a sua principal música...
                </a>
            </div>
            <div class="lado-direito">
                <article class="texto-artista">
                    <p>
                        Formado na Califórnia em 1994, o System of a Down é uma influente banda de metal alternativo composta por Serj Tankian, 
                        Daron Malakian, Shavo Odadjian e John Dolmayan. Unindo o peso do heavy metal com melodias inusitadas e fortes influências do Oriente Médio, 
                        uma sonoridade definida por Daron como "se o Slayer e os Beatles tivessem um filho", o quarteto tem em comum a ascendência armênia, o que reflete 
                        diretamente em seu ativismo. Após o disco de estreia em 1998, a banda explodiu globalmente com o álbum Toxicity (2001) e o projeto duplo Mezmerize e Hypnotize (2005), 
                        destacando-se por letras que mesclam dadaísmo e duras críticas sociais. Seus principais sucessos incluem "Chop Suey!" (boicotada nas rádios após o 11 de Setembro), 
                        "Prison Song" (crítica ao sistema carcerário e à guerra às drogas), a vencedora do Grammy "B.Y.O.B." (um protesto antimilitarista contra a Guerra do Iraque) e faixas 
                        como "P.L.U.C.K.", que exigem o reconhecimento do Genocídio Armênio. Devido a divergências criativas, a banda entrou em hiato em 2006 e, embora tenha retornado às turnês em 2010, 
                        não grava novos discos; suas únicas músicas inéditas em 15 anos foram "Protect the Land" e "Genocidal Humanoidz" (2020), lançadas exclusivamente para denunciar a guerra e arrecadar 
                        fundos humanitários para a Armênia. 
                    </p>
                </article>
            </div>
        </section>
    </main>
</body>
</html>