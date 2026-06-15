<?php
session_start();

if (!isset($_SESSION['usuario'])) {
    header('Location: login.php');
    exit;
}

$nome = $_SESSION['usuario'];
$email = $_SESSION['email'];
$senha = $_SESSION['senha_visivel'] ?? '';
$foto = $_SESSION['foto'] ?? 'assets/perfil.png';
?>
<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Perfil</title>
    <link rel="stylesheet" href="assets/estilo_perfil.css">
    <link rel="stylesheet" href="assets/estilo_index.css">
</head>

<body>

    <main class="pagina-perfil">

        <?php include_once 'includes/cabecalho.php'; ?>

        <section class="card-perfil">
            <h1>Meu Perfil</h1>

            <div class="foto-perfil-area">
                <img class="foto-perfil" src="<?php echo htmlspecialchars($foto); ?>" alt="Foto de perfil">

                <form action="controlles/proc_usuario.php?funcao=foto" method="post" enctype="multipart/form-data">
                    <label class="botao-foto" for="foto">Adicionar foto</label>
                    <input type="file" name="foto" id="foto" accept="image/*" onchange="this.form.submit()">
                </form>
            </div>

            <div class="campo-perfil">
                <label>Nome</label>
                <p><?php echo htmlspecialchars($nome); ?></p>
            </div>

            <div class="campo-perfil">
                <label>Email</label>
                <p><?php echo htmlspecialchars($email); ?></p>
            </div>

            <div class="campo-perfil">
                <label>Senha</label>

                <div class="senha-area">
                    <input
                        type="password"
                        id="senhaPerfil"
                        value="<?php echo htmlspecialchars($senha); ?>"
                        readonly>

                    <button type="button" id="botaoSenha" onclick="mostrarSenha()">
                        Mostrar
                    </button>
                </div>
            </div>

            <a class="sair-perfil" href="logout.php">Sair da conta</a>
        </section>

    </main>

    <script>
        function mostrarSenha() {
            const campoSenha = document.getElementById('senhaPerfil');
            const botaoSenha = document.getElementById('botaoSenha');

            if (campoSenha.type === 'password') {
                campoSenha.type = 'text';
                botaoSenha.textContent = 'Ocultar';
            } else {
                campoSenha.type = 'password';
                botaoSenha.textContent = 'Mostrar';
            }
        }
    </script>
</body>
</html>