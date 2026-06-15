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
    <title>Djavan</title>
    <link rel="stylesheet" href="assets/estilo_artistas.css">
</head>

<body>
    <main class="pagina-artista">
        <?php include_once 'includes/cabecalho.php'; ?>
        <section class="conteudo-artista">
            <div class="lado-esquerdo">
                <h1 class="titulo-genero-artista">MPB<span>♪</span></h1>
                <div class="foto-artista">
                    <img src="assets/djavan.png" alt="Djavan">
                </div>
                <a class="musica-principal" href="oceano.php" >
                    Veja a sua principal música...
                </a>
            </div>
            <div class="lado-direito">
                <article class="texto-artista">
                    <p>
                        Djavan Caetano Viana (1949, Maceió - AL) é um dos artistas mais versáteis da MPB, celebrando 50 anos de carreira em 2025 com múltiplos prêmios Grammy. 
                        Na juventude, quase seguiu carreira no futebol, mas escolheu a música e mudou-se para o Rio de Janeiro, onde o sucesso chegou a partir de 1975 com "Fato Consumado". 
                        Seu estilo inconfundível mescla jazz, soul e ritmos regionais, rendendo clássicos que marcam épocas e contextos: "Flor de Lis" foi seu grande cartão de visita; "Cara de Índio" 
                        trouxe uma reflexão sobre a exclusão dos povos originários; "Samurai" consolidou sua fase internacional gravada em Los Angeles com a participação de Stevie Wonder; "Soweto" 
                        destacou sua ancestralidade africana em tom de protesto; e "Oceano" tornou-se o maior hit comercial e televisivo de sua trajetória. Na vida pessoal, 
                        testes de DNA confirmaram suas raízes maternas africanas e paternas europeias, espelhando a rica mistura que compõe sua obra. 
                        Pai de cinco filhos de dois casamentos e empresário dono de sua própria gravadora, Djavan mantém um legado imenso e ativo, coroado por lançamentos recentes e pela turnê comemorativa "Djavanear".
                    </p>
                </article>
            </div>
        </section>
    </main>
</body>
</html>