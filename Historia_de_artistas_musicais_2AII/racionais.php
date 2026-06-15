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
    <title>Racionais</title>
    <link rel="stylesheet" href="assets/estilo_artistas.css">
</head>

<body>
    <main class="pagina-artista">
        <?php include_once 'includes/cabecalho.php'; ?>
        <section class="conteudo-artista">
            <div class="lado-esquerdo">
                <h1 class="titulo-genero-artista">RAP<span>♪</span></h1>
                <div class="foto-artista">
                    <img src="assets/racionais.png" alt="Racionais">
                </div>
                <a class="musica-principal" href="diario.php" >
                    Veja a sua principal música...
                </a>
            </div>
            <div class="lado-direito">
                <article class="texto-artista">
                    <p>
                        Fundado em São Paulo em 1988 por Mano Brown, Ice Blue, Edi Rock e KL Jay, o Racionais MC's é o grupo de rap mais influente do Brasil, 
                        consagrado por transformar suas composições em crônicas sociais que denunciam o racismo estrutural, a miséria e a violência policial nas periferias. 
                        Após despontar com Holocausto Urbano (1990), o quarteto conquistou impacto nacional com os álbuns históricos Raio X Brasil (1993), Sobrevivendo no Inferno (1997) 
                        — que vendeu 500 mil cópias e virou leitura obrigatória de vestibular — e o disco duplo Nada como um Dia após o Outro Dia (2002). Suas músicas mais marcantes foram escritas 
                        com forte propósito de conscientização: "Fim de Semana no Parque" contrapõe a desigualdade social, "Diário de um Detento" relata a crueza do sistema carcerário e "Negro Drama" 
                        reflete profundamente sobre a identidade negra e o preço do sucesso. Mantendo uma postura antimídia e engajada em ações comunitárias, o grupo seguiu inovando ao abraçar o gênero trap 
                        em Cores & Valores (2014) e ao estrear no Rock in Rio (2022). A consagração de seu impacto histórico, estético e político consolidou-se em 2025, quando os quatro integrantes foram agraciados 
                        com o título de Doutores Honoris Causa pela Unicamp, legitimando os Racionais MC's como um patrimônio fundamental do pensamento social brasileiro.
                    </p>
                </article>
            </div>
        </section>
    </main>
</body>
</html>