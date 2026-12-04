<?php
/*
 * =============================================
 * ARQUIVO: instalar.php
 * FUNÇÃO: Cadastrar jogos no banco de dados
 * =============================================
 */

include('valida_sessao.php');
include('conexao.php');

$mensagem = null;
$class = null;

// Função para validar a URL do jogo e se utiliza HTTP ou HTTPS.
function validarUrlJogo($url)
{
    if (!filter_var($url, FILTER_VALIDATE_URL)) {
        return false;
    }

    $protocolo = parse_url($url, PHP_URL_SCHEME);

    return ($protocolo == 'http' || $protocolo == 'https');
}

// Função para salvar a imagem da capa

//isset($arquivo): verifica se a variável $arquivo existe e não é null.
//!isset($arquivo): o ! significa negação. Portanto, verifica se a variável não existe ou é null.
//$arquivo['error'] == 4: verifica se nenhum arquivo foi enviado pelo formulário.
function salvarImagem($arquivo)
{

    if (!isset($arquivo) || $arquivo['error'] == 4) {
        return "";
    }

    if ($arquivo['error'] != 0) {
        return "Erro ao enviar a imagem.";
    }

    // Verifica o tamanho máximo de 5 MB
    if ($arquivo['size'] > 5 * 1024 * 1024) {
        return "A imagem deve ter no máximo 5 MB.";
    }

    // Verifica se o arquivo é uma imagem
    //$arquivo['tmp_name']: é o caminho temporário onde o PHP guarda o arquivo enviado pelo formulário durante o processamento.

    //getimagesize(): é uma função do PHP que verifica as informações da imagem, como largura, altura e formato.
    $imagem = getimagesize($arquivo['tmp_name']);

    if ($imagem === false) {
        return "O arquivo enviado não é uma imagem válida.";
    }

    // Verifica o tipo da imagem(PNG OU JPG)
    $tipo = $imagem[2];

    if ($tipo != IMAGETYPE_JPEG && $tipo != IMAGETYPE_PNG) {
        return "Envie uma imagem JPG ou PNG.";
    }

    // Cria a pasta caso ela não exista
    $pasta = "img/jogos/";

    if (!is_dir($pasta)) {
        mkdir($pasta, 0777, true);
    }

    // Define o nome da imagem
    $nomeImagem = uniqid() . ".jpg";
    $caminho = $pasta . $nomeImagem;

    // Salva a imagem
    if (move_uploaded_file($arquivo['tmp_name'], $caminho)) {
        return $caminho;
    }

    return "Erro ao salvar a imagem.";
}

// CREATE
if ($_SERVER['REQUEST_METHOD'] == 'POST') {


    $nome = $_POST['nome'] ?? '';
    $genero = $_POST['genero'] ?? '';
    $empresa = $_POST['empresa'] ?? '';
    $url_jogo = $_POST['url_jogo'] ?? '';
    $descricao = $_POST['descricao'] ?? '';

    $imagem_capa = "";

    // Verifica os campos obrigatórios
    if (empty($nome) || empty($genero) || empty($url_jogo)) {

        $class = "error";
        $mensagem = "Preencha todos os campos obrigatórios.";

        //Valida se a URL é valida
    } elseif (!validarUrlJogo($url_jogo)) {

        $class = "error";
        $mensagem = "Digite uma URL válida.";
    } else {

        // Recebe e salva a imagem
        $resultadoImagem = salvarImagem($_FILES['imagem_capa'] ?? null);

        if (strpos($resultadoImagem, "Erro") === 0 || strpos($resultadoImagem, "Envie") === 0 || strpos($resultadoImagem, "A imagem") === 0) {

            $class = "error";
            $mensagem = $resultadoImagem;
        } else {

            $imagem_capa = $resultadoImagem;

            // Prepared statement
            $stmt = $conn->prepare(
                "INSERT INTO jogos (nome, genero, empresa, url_jogo, imagem_capa, descricao)
                 VALUES (?, ?, ?, ?, ?, ?)"
            );

            $stmt->bind_param(
                "ssssss",
                $nome,
                $genero,
                $empresa,
                $url_jogo,
                $imagem_capa,
                $descricao
            );

            if ($stmt->execute()) {
                $class = "success";
                $mensagem = "Jogo cadastrado com sucesso!";
            } else {
                $class = "error";
                $mensagem = "Erro ao cadastrar o jogo: " . $stmt->error;
            }

            $stmt->close();
        }
    }
}
?>


<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NextLore</title>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>

<body class="pagina-cadastrar pagina-formulario">
    <header class="page-header">
        <!-- Logotipo compartilhado do NextLore. -->
        <a href="index.php" class="brand-logo" aria-label="NextLore - início">
            <img src="img/Logotipo.webp" alt="NextLore">
        </a>
        <h2>CADASTRAR JOGOS</h2>
        <a href="index.php" class="btn-back">Voltar</a>
        <a href="biblioteca.php" class="btn-fourth">Meus Jogos</a>
    </header>

    <main>
        <form method="post" action="#" enctype="multipart/form-data">
            <div class="form-grid">
                <div class="form-group">
                    <label for="nome">Nome do Jogo</label>
                    <input type="text" id="nome" name="nome" required placeholder="Ex: GTA VI, League of Legends...">
                </div>

                <div class="form-group">
                    <label for="genero">Gênero</label>
                    <input type="text" id="genero" name="genero" required placeholder="Ex: Ação, Aventura...">
                </div>

                <div class="form-group">
                    <label for="empresa">Empresa</label>
                    <input type="text" id="empresa" name="empresa" placeholder="Ex: Riot Games, Rockstar...">
                </div>

                <div class="form-group">
                    <label for="url_jogo">URL do Jogo</label>
                    <input type="url" id="url_jogo" name="url_jogo" required placeholder="Cole a URL do jogo">
                </div>

                <div class="form-group full-width">
                    <label for="imagem_capa">Capa do Jogo</label>
                    <input type="file" id="imagem_capa" name="imagem_capa" accept="image/*">
                </div>

                <div class="form-group full-width">
                    <label for="descricao">Descrição</label>
                    <textarea id="descricao" name="descricao" placeholder="Escreva sobre o jogo (opcional)."></textarea>
                </div>

                <div class="form-actions full-width">
                    <button type="submit" class="btn-secundary">CADASTRAR</button>
                </div>
            </div>
        </form>
    </main>
</body>

</html>