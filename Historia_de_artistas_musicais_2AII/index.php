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
    <title>Página Inicial</title>
    <link href="https://fonts.googleapis.com/css2?family=Knewave&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/estilo_index.css">
</head>

<body>
    <main class="pagina">
        <section class="topo">
            <?php include 'includes/cabecalho.php'; ?>
            <img class="logo-img1" src="assets/logo.png" alt="História de Artistas">
            <div class="topo-titulo">
                <div class="notas">
                    <span class="nota nota-1">♪</span>
                    <span class="nota nota-2">♫</span>
                    <span class="nota nota-3">♪</span>
                    <span class="nota nota-4">𝄞</span>
                    <span class="nota nota-5">𓏢</span>
                </div>
                <h1>SEJA BEM VINDO!!</h1>
            </div>
        </section>
        <section class="texto-principal">
            <p>
                QUEM CURTE MÚSICA, NORMALMENTE TEM VONTADE DE SABER MAIS SOBRE SEUS ARTISTAS PREFERIDOS,
                NÃO É VERDADE? MESMO QUANDO A GENTE NÃO É FÃ DE ALGUÉM, É INTERESSANTE SABER MAIS SOBRE
                SUA TRAJETÓRIA PESSOAL E ARTÍSTICA, E É AÍ QUE ENTRAM OS CONHECIMENTOS DOS GÊNEROS E SEUS
                ARTISTAS. ALÉM DE SER MUITO ÚTIL, FAZ COM QUE AS PESSOAS BUSQUEM REFERÊNCIAS E AMPLIEM SEUS
                REPERTÓRIOS CULTURAIS, SOCIAIS E INTELECTUAIS.
            </p>
        </section>
        <section class="faixa">
            <a href="generos.php">
                <button>
                    EXPLORE A HISTÓRIA, OS ARTISTAS E AS MÚSICAS QUE
                    DEFINIRAM OS MAIORES GÊNEROS DA MÚSICA MUNDIAL.
                </button>
            </a>
        </section>
        <a class="seta" href=""></a>
    </main>
</body>

</html>