<?php
/*
 * =============================================
 * ARQUIVO: biblioteca.php
 * FUNÇÃO: Listar, filtrar e excluir jogos
 * =============================================
 */

include('valida_sessao.php');
include('conexao.php');

// Inicialização das variáveis
$mensagem = null;
$tipo_msg = null;


// -----------------------------------------------
// MONTAGEM DOS FILTROS DINÂMICOS
// -----------------------------------------------

$where = "1=1";
$params = [];
$types = "";

// Filtro por gênero
if (!empty($_GET['genero'])) {

    $where .= " AND genero = ?";
    $params[] = $_GET['genero'];
    $types .= "s";
}

// Filtro por nome
if (!empty($_GET['busca'])) {

    $where .= " AND nome LIKE ?";
    $params[] = "%" . $_GET['busca'] . "%";
    $types .= "s";
}


// -----------------------------------------------
// DELETE
// -----------------------------------------------

if (isset($_GET['delete_id'])) {

    $id = intval($_GET['delete_id']);

    // Busca a imagem do jogo antes de excluir
    $stmt = $conn->prepare("SELECT imagem_capa FROM jogos WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();

    $arq = $stmt->get_result()->fetch_assoc();
    $stmt->close();

    // Exclui a imagem da pasta
    if ($arq && !empty($arq['imagem_capa']) && file_exists($arq['imagem_capa'])) {
        unlink($arq['imagem_capa']);
    }

    // Exclui o jogo do banco de dados
    $stmt = $conn->prepare("DELETE FROM jogos WHERE id = ?");
    $stmt->bind_param("i", $id);

    $tipo_msg = $stmt->execute() ? "success" : "error";

    $mensagem = $tipo_msg === "success"
        ? "Jogo excluído com sucesso!"
        : "Erro ao excluir o jogo: " . $stmt->error;

    $stmt->close();
}


// -----------------------------------------------
// CARREGA OS GÊNEROS PARA O SELECT
// -----------------------------------------------

$generos = $conn->query(
    "SELECT DISTINCT genero FROM jogos
     WHERE genero != ''
     ORDER BY genero"
);


// -----------------------------------------------
// CONSULTA PRINCIPAL COM FILTROS
// -----------------------------------------------

$sql = "SELECT * FROM jogos
        WHERE $where
        ORDER BY nome";

if (!empty($params)) {

    // Com filtros → prepared statement
    $stmt = $conn->prepare($sql);
    $stmt->bind_param($types, ...$params);
    $stmt->execute();

    $jogos = $stmt->get_result();

} else {

    // Sem filtros → query simples
    $jogos = $conn->query($sql);
}

?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Next Lore</title>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body class="pagina-cadastrar pagina-biblioteca">
      <div class="page-header">
        <h2>MEUS JOGOS</h2>
<!-- Voltar ao menu -->
        <a href="index.php" class="btn-fifth">Voltar</a>

        <!-- Adicionar novo jogo -->
         <a href="instalar.php" class="btn-fourth">Novo Jogo</a>
      </div>

      <!-- ========== FILTROS ==========
  Nesta fase eles só aparecem (não filtram de verdade).
  method="get": na Sprint 2 o que a pessoa escolher vai aparecer no endereço
    -->
 <div class="filters">
 <form method="get" class="filter-form" action="#">

     <div class="filter-group">


        <div class="filter-item">
            <label for="nome">Nome do Jogo</label>
            <input type="text" id="nome" name="nome"
            value="<?php echo htmlspecialchars($_GET['nome'] ?? ''); ?>"
            placeholder="Pesquisar...">

        </div>

         <div class="filter-item">
            <label for="genero">Gênero</label>
            <!-- o select é uma lista para o usuário escolher uma opção. -->
             <select name="genero" id="genero">
                <option value="">Todos</option>
                <option value="1">Ação</option>
                <option value="2">Aventura</option>
                <option value="3">RPG</option>
                <option value="4">Estratégia</option>
                <option value="5">FPS</option>
                <option value="6">Battle Royale</option>
                <option value="7">MOBA</option>
                <option value="8">Simulação</option>
                <option value="9">Puzzle</option>
             </select>
             </div>
     </div>

     <!-- Área do botão de filtrar -->
      <div class="filter-actions">
        <button type="submit" class="btn-primary">Filtrar</button>
      </div>
    </form>
</div>


<!-- Tabela de meus jogos -->

<section class="biblioteca">
    <h1>BIBLIOTECA</h1>

    <!-- Criando tabela -->
     <div class="table-container">
        <table>
            <thead>
                <!-- Cabeçalho da tabela -->
                 <tr>
                    <th>Capa</th>
                    <th>Nome</th>
                    <th>Gêneros</th>
                    <th>Jogar</th>
                    <th>Ações</th>

                 </tr>
            </thead>

            <tbody>
                <!-- Corpo da tabela -->
                 <tr>
                    <td class="game-cover"><img src="img/valorant.png" alt="Capa de Valorant"></td>
                    <td>Valorant</td>
                    <td>FPS</td>
                    <td class="game-actions" colspan="2">
                        <div class="game-action-buttons">
                            <a href="<?php echo htmlspecialchars($jogo['url_jogo']); ?>" target="_blank" rel="noopener noreferrer" class="botao-jogar">Jogar</a>
                            <a href="#" class="btn-delete">Excluir</a>
                        </div>
                    </td>
                 </tr>
            </tbody>
        </table>
     </div>
</section>
</body>
</html>