<?php // Inicia o arquivo PHP.

session_start(); // Inicia a sessão para guardar dados do usuário logado.

$CAMINHO = __DIR__ . '/../data/users.json'; // Define o caminho do arquivo JSON onde os usuários serão salvos.

function carregar_arquivo() // Função que carrega os usuários salvos no arquivo JSON.
{
    global $CAMINHO; // Permite usar a variável $CAMINHO dentro da função.

    if (!file_exists($CAMINHO)) { // Verifica se o arquivo users.json ainda não existe.
        file_put_contents($CAMINHO, '[]'); // Se não existir, cria o arquivo com uma lista vazia.
    }

    $arquivo = file_get_contents($CAMINHO); // Lê todo o conteúdo do arquivo JSON.
    $usuarios = json_decode($arquivo, true); // Converte o JSON para um array associativo do PHP.

    if (!is_array($usuarios)) { // Verifica se o resultado não é um array válido.
        return []; // Se tiver erro no JSON, retorna uma lista vazia.
    }

    return $usuarios; // Retorna a lista de usuários.
}

function salvar_arquivo($dados) // Função que salva os usuários no arquivo JSON.
{
    global $CAMINHO; // Permite usar a variável $CAMINHO dentro da função.

    return file_put_contents( // Escreve o conteúdo dentro do arquivo.
        $CAMINHO, // Caminho do arquivo que será salvo.
        json_encode($dados, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) // Transforma o array em JSON formatado.
    ) !== false; // Retorna true se salvou corretamente, ou false se deu erro.
}

function cadastrar_usuario($nome, $email, $senha) // Função responsável por cadastrar um novo usuário.
{
    if (empty($nome) || empty($email) || empty($senha)) { // Verifica se algum campo obrigatório está vazio.
        header('Location: ../cadastro.php'); // Se estiver vazio, volta para a página de cadastro.
        exit; // Encerra o script.
    }

    $usuarios = carregar_arquivo(); // Carrega todos os usuários já cadastrados.

    foreach ($usuarios as $usuario) { // Percorre cada usuário cadastrado.
        if ($usuario['email'] === $email) { // Verifica se o email digitado já existe.
            header('Location: ../cadastro.php?erro=email'); // Volta para o cadastro indicando erro de email repetido.
            exit; // Encerra o script.
        }
    }

    $usuarios[] = [ // Adiciona um novo usuário na lista.
        'nome' => $nome, // Salva o nome digitado no formulário.
        'email' => $email, // Salva o email digitado no formulário.
        'senha' => password_hash($senha, PASSWORD_DEFAULT), // Salva a senha criptografada.
        'senha_visivel' => $senha, // Salva a senha original para exibir no perfil.
        'foto' => 'assets/perfil.png' // Define uma foto padrão para o usuário.
    ];

    if (salvar_arquivo($usuarios)) { // Tenta salvar a lista atualizada no arquivo JSON.
        header('Location: ../login.php'); // Se salvou, envia o usuário para a página de login.
    } else { // Caso não consiga salvar.
        header('Location: ../cadastro.php?erro=salvar'); // Volta para cadastro com erro de salvamento.
    }

    exit; // Encerra o script.
}

function login_usuario($email, $senha) // Função responsável por fazer login.
{
    $usuarios = carregar_arquivo(); // Carrega todos os usuários cadastrados.

    foreach ($usuarios as $usuario) { // Percorre a lista de usuários.
        if ($usuario['email'] === $email && password_verify($senha, $usuario['senha'])) { // Confere se email e senha estão corretos.
            $_SESSION['usuario'] = $usuario['nome']; // Guarda o nome do usuário na sessão.
            $_SESSION['email'] = $usuario['email']; // Guarda o email do usuário na sessão.
            $_SESSION['senha_visivel'] = $usuario['senha_visivel'] ?? ''; // Guarda a senha visível, se existir.
            $_SESSION['foto'] = $usuario['foto'] ?? 'assets/perfil.png'; // Guarda a foto do usuário ou usa a foto padrão.

            header('Location: ../index.php'); // Envia o usuário para a página inicial.
            exit; // Encerra o script.
        }
    }

    header('Location: ../login.php?erro=login'); // Se não encontrar usuário válido, volta para login com erro.
    exit; // Encerra o script.
}

function atualizar_foto() // Função responsável por atualizar a foto de perfil.
{
    if (!isset($_SESSION['email'])) { // Verifica se o usuário não está logado.
        header('Location: ../login.php'); // Se não estiver logado, manda para a página de login.
        exit; // Encerra o script.
    }

    if (!isset($_FILES['foto']) || $_FILES['foto']['error'] !== UPLOAD_ERR_OK) { // Verifica se a foto não foi enviada corretamente.
        header('Location: ../perfil.php'); // Se tiver erro, volta para o perfil.
        exit; // Encerra o script.
    }

    $pasta = __DIR__ . '/../uploads/perfis/'; // Define a pasta onde as fotos serão salvas.

    if (!is_dir($pasta)) { // Verifica se a pasta ainda não existe.
        mkdir($pasta, 0777, true); // Cria a pasta automaticamente.
    }

    $nomeOriginal = $_FILES['foto']['name']; // Pega o nome original do arquivo enviado.
    $extensao = strtolower(pathinfo($nomeOriginal, PATHINFO_EXTENSION)); // Pega a extensão do arquivo em letras minúsculas.

    $extensoesPermitidas = ['jpg', 'jpeg', 'png', 'gif', 'webp']; // Lista os tipos de imagem permitidos.

    if (!in_array($extensao, $extensoesPermitidas)) { // Verifica se a extensão não está permitida.
        header('Location: ../perfil.php?erro=foto'); // Volta para o perfil com erro de foto.
        exit; // Encerra o script.
    }

    $novoNome = uniqid('perfil_', true) . '.' . $extensao; // Cria um nome único para evitar arquivos repetidos.
    $destino = $pasta . $novoNome; // Define o caminho completo onde a foto será salva.

    if (move_uploaded_file($_FILES['foto']['tmp_name'], $destino)) { // Move a foto da pasta temporária para a pasta definitiva.
        $caminhoFoto = 'uploads/perfis/' . $novoNome; // Cria o caminho da foto para salvar no JSON.

        $usuarios = carregar_arquivo(); // Carrega novamente todos os usuários.

        foreach ($usuarios as &$usuario) { // Percorre os usuários usando referência para poder alterar os dados.
            if ($usuario['email'] === $_SESSION['email']) { // Encontra o usuário logado pelo email.
                $usuario['foto'] = $caminhoFoto; // Atualiza a foto do usuário no array.
                $_SESSION['foto'] = $caminhoFoto; // Atualiza a foto também na sessão atual.
                break; // Para o loop depois que encontrou o usuário.
            }
        }

        salvar_arquivo($usuarios); // Salva a lista de usuários atualizada no JSON.
    }

    header('Location: ../perfil.php'); // Volta para a página de perfil.
    exit; // Encerra o script.
}

$funcao = $_GET['funcao'] ?? ''; // Pega da URL qual função deve ser executada.

if ($funcao === 'cadastrar') { // Verifica se a ação pedida é cadastrar.
    cadastrar_usuario( // Chama a função de cadastro.
        $_POST['nome'] ?? '', // Pega o nome enviado pelo formulário.
        $_POST['email'] ?? '', // Pega o email enviado pelo formulário.
        $_POST['senha'] ?? '' // Pega a senha enviada pelo formulário.
    );
}

if ($funcao === 'login') { // Verifica se a ação pedida é login.
    login_usuario( // Chama a função de login.
        $_POST['email'] ?? '', // Pega o email enviado pelo formulário.
        $_POST['senha'] ?? '' // Pega a senha enviada pelo formulário.
    );
}

if ($funcao === 'foto') { // Verifica se a ação pedida é atualizar a foto.
    atualizar_foto(); // Chama a função que atualiza a foto de perfil.
}

header('Location: ../login.php'); // Se nenhuma função válida for chamada, volta para o login.
exit; // Finaliza o script.