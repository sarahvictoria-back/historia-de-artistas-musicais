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
    <title>Cadastro</title>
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
        <h2>Cadastro</h2>
        <p>ACadastre-se para explorar</p>
        <form class="formulario" action="controlles/proc_usuario.php?funcao=cadastrar" method="post">
            <label for="nome">Nome</label>
            <input type="text" name="nome" id="nome" required>
            <label for="email">Email</label>
            <input type="email" name="email" id="email" required>
            <label for="senha">Senha</label>
            <input type="password" name="senha" id="senha" required>
            <button type="submit">
                Acessar <span>→</span>
            </button>
        </form>
        <a href="login.php">Já tem uma conta? Entrar</a>
    </div>
</body>

</html>















<form class="form-cadastro" action="controlles/proc_usuario.php?funcao=cadastrar" method="post">
    <label for="nome">Nome</label>
    <input type="text" name="nome" id="nome" required>

    <label for="email">Email</label>
    <input type="email" name="email" id="email" required>

    <label for="senha">Senha</label>
    <input type="password" name="senha" id="senha" required>

    <button type="submit">
        Acessar <span>→</span>
    </button>
</form>