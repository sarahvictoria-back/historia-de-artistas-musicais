<?php
session_start();
if (isset($_SESSION['usuario'])) {
    header('Location: index.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Primiera Página</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Rock+Salt&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/estilo_login.css">
</head>

<body>
    <img class="logo-img" src="assets/logo.png" alt="História de Artistas">
    <div class="login">
        <div class="titulo">
            <h1>Historia de Artistas Musicais</h1>
        </div>
        <h2>Entrar</h2>
        <p>Acesse sua conta para explorar</p>
        <form class="formulario" action="controlles/proc_usuario.php?funcao=login" method="post">
            <label for="nome">Nome</label>
            <input type="text" placeholder="Joaquin" name="nome" id="nome">
            <label for="email">Email</label>
            <input type="text" placeholder="exemplo@gmail.com" name="email" id="email">
            <label for="senha">Senha</label>
            <input type="password" placeholder="senha" name="senha" id="senha">
            <button type="submit">
                Acessar <span>→</span>
            </button>
            </form>
            <a href="cadastro.php">Não tem conta? Faça o seu cadastro</a>
    </div>
</body>

</html>