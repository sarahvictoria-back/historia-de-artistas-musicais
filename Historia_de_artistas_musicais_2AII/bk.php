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
    <title>BK</title>
    <link rel="stylesheet" href="assets/estilo_artistas.css">
</head>

<body>
    <main class="pagina-artista">
        <?php include_once 'includes/cabecalho.php'; ?>
        <section class="conteudo-artista">
            <div class="lado-esquerdo">
                <h1 class="titulo-genero-artista">RAP<span>♪</span></h1>
                <div class="foto-artista">
                    <img src="assets/bk.png" alt="BK">
                </div>
                <a class="musica-principal" href="icarus.php">
                    Veja a sua principal música...
                </a>
            </div>
            <div class="lado-direito">
                <article class="texto-artista">
                    <p>
                        BK' (Abebe Bikila Costa Santos, 1989) é um dos rappers e compositores mais influentes do hip-hop brasileiro. 
                        Nascido na Cidade de Deus e criado no Catete, no Rio de Janeiro, ele estudou cinema antes de iniciar sua carreira musical 
                        no rap underground com o grupo Nectar Gang. Sua trajetória solo foi consagrada pelo aclamado álbum de estreia Castelos & Ruínas (2016) e por participações marcantes, 
                        como na cypher "Favela Vive 2", onde denunciou o racismo estrutural e a violência policial. Ao longo dos anos, o artista consolidou seu prestígio com obras marcadas por forte crítica social, 
                        vivência urbana e ancestralidade. Em O Líder em Movimento (2020), exaltou o orgulho negro e líderes históricos como Malcolm X. Demonstrando grande versatilidade estética, BK' misturou funk e samba no EP Cidade do Pecado (2021) 
                        e alcançou recordes de streaming com Ícarus (2022). Em sua fase mais recente, lançou Diamantes, Lágrimas e Rostos para Esquecer (2025), um manifesto de vulnerabilidade que contou com a colaboração de lendas da MPB 
                        como Milton Nascimento e Djavan. Inspirado pelo legado ativista de sua mãe, o rapper hoje comanda o selo Gigantes, mantendo-se na vanguarda do gênero nacional. 
                    </p>
                </article>
            </div>
        </section>
    </main>
</body>
</html>