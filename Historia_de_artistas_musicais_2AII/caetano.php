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
    <title>Caetano Veloso</title>
    <link rel="stylesheet" href="assets/estilo_artistas.css">
</head>

<body>
    <main class="pagina-artista">
        <?php include_once 'includes/cabecalho.php'; ?>
        <section class="conteudo-artista">
            <div class="lado-esquerdo">
                <h1 class="titulo-genero-artista">MPB<span>♪</span></h1>
                <div class="foto-artista">
                    <img src="assets/caetano.png" alt="Caetano Veloso">
                </div>
                <a class="musica-principal" href="proibido.php" >
                    Veja a sua principal música...
                </a>
            </div>
            <div class="lado-direito">
                <article class="texto-artista">
                    <p>
                        Caetano Veloso (1942, Santo Amaro - BA) é um dos maiores nomes da música brasileira, com uma carreira de mais de seis décadas marcada pela reinvenção. 
                        Influenciado por João Gilberto, iniciou sua trajetória nos anos 1960 e liderou o revolucionário movimento Tropicalista em 1968 com a inovadora "Alegria, Alegria". 
                        O teor de protesto de músicas como "É Proibido Proibir" resultou em sua prisão pela ditadura e exílio em Londres, onde compôs a melancólica "London London". Retornando ao Brasil, 
                        seguiu compondo clássicos que muitas vezes eram homenagens diretas, como "Tigresa" (para Sônia Braga) e "Sampa" (para São Paulo), e atingiu seu maior sucesso comercial com a regravação de "Sozinho" (1998). 
                        Na vida pessoal, é pai de Moreno, Zeca e Tom, e esteve no centro de debates públicos, como a polêmica tentativa de barrar biografias não autorizadas em 2013 e vitórias judiciais contra difamações na internet. 
                        Vencedor de múltiplos prêmios Grammy e eleito o 4º maior artista brasileiro pela revista Rolling Stone, Caetano consolidou um legado de imenso valor poético, intelectual e cultural.
                    </p>
                </article>
            </div>
        </section>
    </main>
</body>

</html>