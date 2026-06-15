<?php
session_start();
$CAMINHO = __DIR__ . '/../data/users.json';
function carregar_arquivo()
{
    global $CAMINHO;
    if (!file_exists($CAMINHO)) {
        file_put_contents($CAMINHO, '[]');
    }
    $arquivo = file_get_contents($CAMINHO);
    $usuarios = json_decode($arquivo, true);
    if (!is_array($usuarios)) {
        return [];
    }
    return $usuarios;
}
function salvar_arquivo($dados)
{
    global $CAMINHO;
    return file_put_contents(
        $CAMINHO,
        json_encode($dados, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)
    ) !== false;
}
function cadastrar_usuario($nome, $email, $senha)
{
    if (empty($nome) || empty($email) || empty($senha)) {
        header('Location: ../cadastro.php');
        exit;
    }
    $usuarios = carregar_arquivo();
    foreach ($usuarios as $usuario) {
        if ($usuario['email'] === $email) {
            header('Location: ../cadastro.php?erro=email');
            exit;
        }
    }
    $usuarios[] = [
        'nome' => $nome,
        'email' => $email,
        'senha' => password_hash($senha, PASSWORD_DEFAULT),
        'senha_visivel' => $senha,
        'foto' => 'assets/perfil.png'
    ];
    if (salvar_arquivo($usuarios)) {
        header('Location: ../login.php');
    } else {
        header('Location: ../cadastro.php?erro=salvar');
    }
    exit;
}
function login_usuario($email, $senha)
{
    $usuarios = carregar_arquivo();
    foreach ($usuarios as $usuario) {
        if ($usuario['email'] === $email && password_verify($senha, $usuario['senha'])) {
            $_SESSION['usuario'] = $usuario['nome'];
            $_SESSION['email'] = $usuario['email'];
            $_SESSION['senha_visivel'] = $usuario['senha_visivel'] ?? '';
            $_SESSION['foto'] = $usuario['foto'] ?? 'assets/perfil.png';
            header('Location: ../index.php');
            exit;
        }
    }
    header('Location: ../login.php?erro=login');
    exit;
}
function atualizar_foto()
{
    if (!isset($_SESSION['email'])) {
        header('Location: ../login.php');
        exit;
    }
    if (!isset($_FILES['foto']) || $_FILES['foto']['error'] !== UPLOAD_ERR_OK) {
        header('Location: ../perfil.php');
        exit;
    }
    $pasta = __DIR__ . '/../uploads/perfis/';
    if (!is_dir($pasta)) {
        mkdir($pasta, 0777, true);
    }
    $nomeOriginal = $_FILES['foto']['name'];
    $extensao = strtolower(pathinfo($nomeOriginal, PATHINFO_EXTENSION));
    $extensoesPermitidas = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
    if (!in_array($extensao, $extensoesPermitidas)) {
        header('Location: ../perfil.php?erro=foto');
        exit;
    }
    $novoNome = uniqid('perfil_', true) . '.' . $extensao;
    $destino = $pasta . $novoNome;
    if (move_uploaded_file($_FILES['foto']['tmp_name'], $destino)) {
        $caminhoFoto = 'uploads/perfis/' . $novoNome;
        $usuarios = carregar_arquivo();
        foreach ($usuarios as &$usuario) {
            if ($usuario['email'] === $_SESSION['email']) {
                $usuario['foto'] = $caminhoFoto;
                $_SESSION['foto'] = $caminhoFoto;
                break;
            }
        }
        salvar_arquivo($usuarios);
    }
    header('Location: ../perfil.php');
    exit;
}
$funcao = $_GET['funcao'] ?? '';
if ($funcao === 'cadastrar') {
    cadastrar_usuario(
        $_POST['nome'] ?? '',
        $_POST['email'] ?? '',
        $_POST['senha'] ?? ''
    );
}
if ($funcao === 'login') {
    login_usuario(
        $_POST['email'] ?? '',
        $_POST['senha'] ?? ''
    );
}
if ($funcao === 'foto') {
    atualizar_foto();
}
header('Location: ../login.php');
exit;
