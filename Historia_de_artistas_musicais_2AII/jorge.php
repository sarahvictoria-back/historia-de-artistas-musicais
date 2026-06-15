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
    <title>Jorge Ben Jor</title>
    <link rel="stylesheet" href="assets/estilo_artistas.css">
</head>

<body>
    <main class="pagina-artista">
        <?php include_once 'includes/cabecalho.php'; ?>
        <section class="conteudo-artista">
            <div class="lado-esquerdo">
                <h1 class="titulo-genero-artista">MPB<span>♪</span></h1>
                <div class="foto-artista">
                    <img src="assets/jorge.png" alt="Jorge Ben Jor">
                </div>
                <a class="musica-principal" href="taj.php">
                    Veja a sua principal música...
                </a>
            </div>
            <div class="lado-direito">
                <article class="texto-artista">
                    <p>
                        Jorge Ben Jor (nascido no Rio de Janeiro) é um dos músicos mais inovadores do Brasil, com uma trajetória que passa pelas categorias de base do Flamengo 
                        e por um seminário católico antes de se render ao violão aos 18 anos. Marcado pela divergência sobre seu ano de nascimento (1939 ou 1945) e por sua ascendência etíope, 
                        ele revolucionou a música ao criar uma batida de violão inédita que deu origem ao samba-rock e ao sambalanço. O estrelato chegou em 1963 com "Mas Que Nada" e "Chove Chuva", 
                        faixas de ritmo híbrido que quebraram barreiras estéticas no Brasil e se tornaram sucessos históricos nos Estados Unidos. Nas décadas seguintes, consagrou-se nos festivais 
                        com "Fio Maravilha" e "País Tropical", e exaltou a cultura negra no aclamado África Brasil (1976) com "Taj Mahal" — melodia tão contagiante que foi plagiada por Rod Stewart, 
                        gerando um processo revertido em doações à UNICEF. Em 1989, adotou o complemento "Jor" para evitar confusões no exterior com George Benson e, no ano seguinte, abraçou a guitarra e o pop com 
                        "W/Brasil (Chama o Síndico)" (1990), uma encomenda publicitária de Washington Olivetto que virou febre ao homenagear Tim Maia. Eleito o 5º maior artista do país pela Rolling Stone, 
                        Jorge construiu uma obra ímpar, misturando suingue, alquimia, esoterismo e exaltação negra.
                    </p>
                </article>
            </div>
        </section>
    </main>
</body>
</html>