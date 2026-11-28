<?php
header('Content-Type: text/html; charset=utf-8');
require("../conexao.php");

$mensagem = "";
$classe_alerta = "danger";
$r = false;

try {
    if (isset($_POST["id"])) {
        $id = $_POST["id"];
        $nome = isset($_POST["nome"]) ? trim($_POST["nome"]) : "";
        $cpf = isset($_POST["cpf"]) ? trim($_POST["cpf"]) : "";
        $cpf = so_numeros($cpf);   // guarda apenas os dígitos
        $rg = isset($_POST["rg"]) ? trim($_POST["rg"]) : "";
        $matricula = isset($_POST["matricula"]) ? trim($_POST["matricula"]) : "";
        $telefone = isset($_POST["telefone"]) ? trim($_POST["telefone"]) : "";
        $email = isset($_POST["email"]) ? trim($_POST["email"]) : "";
        $data = isset($_POST["data"]) ? trim($_POST["data"]) : "";
        $data = vazio_para_null($data);
        $sex = isset($_POST["sex"]) ? trim($_POST["sex"]) : "";
        $tipocargo = isset($_POST["tipocargo"]) ? trim($_POST["tipocargo"]) : "";
        $qualificacao = isset($_POST["qualificacao"]) ? trim($_POST["qualificacao"]) : "";
        $quantidade = isset($_POST["quantidade"]) ? trim($_POST["quantidade"]) : "";
        $quantidade = vazio_para_null($quantidade);
        $message = isset($_POST["message"]) ? trim($_POST["message"]) : "";
        if ($nome == "") {
            $mensagem = "Por favor, informe: Nome.";
        } else if ($cpf == "") {
            $mensagem = "Por favor, informe: CPF.";
        } else {
            $sql = $db->prepare("select id from funcionarios where cpf = ? and id <> ?");
            $sql->execute(array($cpf, $id));
            if ($sql->fetch()) {
                $mensagem = "Já existe um registro com este CPF.";
            } else {
                $sql = $db->prepare("update funcionarios set nome = ?, cpf = ?, rg = ?, matricula = ?, telefone = ?, email = ?, data_nascimento = ?, genero = ?, tipo_cargo = ?, qualificacao = ?, carga_horaria = ?, descricao_cargo = ? where id = ?");
                $sql->execute(array($nome, $cpf, $rg, $matricula, $telefone, $email, $data, $sex, $tipocargo, $qualificacao, $quantidade, $message, $id));
                $mensagem = "Funcionário alterado com sucesso!";
                $classe_alerta = "success";
            }
        }
        $sql = $db->prepare("select * from funcionarios where id = ?");
        $sql->execute(array($id));
        $r = $sql->fetch();
    } else if (isset($_GET["id"])) {
        $sql = $db->prepare("select * from funcionarios where id = ?");
        $sql->execute(array($_GET["id"]));
        $r = $sql->fetch();
        if (!$r) {
            $mensagem = "Funcionário não encontrado.";
        }
    } else if (isset($_GET["busca"])) {
        $busca = trim($_GET["busca"]);
        $busca = so_numeros($busca);
        $sql = $db->prepare("select * from funcionarios where cpf = ?");
        $sql->execute(array($busca));
        $r = $sql->fetch();
        if (!$r) {
            $mensagem = "Funcionário não encontrado com o CPF informado.";
        }
    }
} catch (PDOException $ex) {
    exit("Erro ao acessar o banco: " . $ex->getMessage());
}
?>
<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta name="keywords" content="pet, petshop, trabalhonota10">
    <meta name="description" content="Trabalho sobre 'Gerenciamento de Petshop' para demonstrar conhecimentos sobre HTML, CSS e PHP">
    <meta charset="UTF-8">
    <meta name="author" content="Denilson P.M., Pablo F.S.L.">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.3.1/dist/css/bootstrap.min.css"
        integrity="sha384-ggOyR0iXCbMQv3Xipma34MD+dH/1fQ784/j6cY/iJTQUOhcWr7x9JvoRxT2MZw1T" crossorigin="anonymous">

    <link rel="stylesheet" type="text/css" href="../css/styles.css">
    <link rel="icon" type="image/x-icon" href="../imagens/favicon.png">
    <title>Petshop - Alteração de Funcionário</title>
</head>

<body class="d-flex flex-column min-vh-100">
    <header>
        <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
            <a class="navbar-brand" href="../index.php">
                <img src="../imagens/favicon.png" width="40" height="40" alt="Logo Meu Petshop" class="d-inline-block align-top mr-2">
            </a>

            <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNavDropdown" aria-controls="navbarNavDropdown" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNavDropdown">
                <ul class="navbar-nav mr-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="../index.php">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="../sobre.html">Sobre</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="../contato.html">Contato</a>
                    </li>

                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="dropClientes" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            Clientes
                        </a>
                        <div class="dropdown-menu" aria-labelledby="dropClientes">
                            <a class="dropdown-item" href="../clientes/cadastro.php">Cadastro</a>
                            <a class="dropdown-item" href="../clientes/consulta.php">Consulta</a>
                            <a class="dropdown-item" href="../clientes/alteracao.php">Alteração</a>
                            <a class="dropdown-item" href="../clientes/remocao.php">Remoção</a>
                        </div>
                    </li>

                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="dropAtendimentos" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            Atendimentos
                        </a>
                        <div class="dropdown-menu" aria-labelledby="dropAtendimentos">
                            <a class="dropdown-item" href="../atendimentos/cadastro.php">Cadastro</a>
                            <a class="dropdown-item" href="../atendimentos/consulta.php">Consulta</a>
                            <a class="dropdown-item" href="../atendimentos/alteracao.php">Alteração</a>
                            <a class="dropdown-item" href="../atendimentos/remocao.php">Remoção</a>
                        </div>
                    </li>

                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="dropAnimais" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            Animais
                        </a>
                        <div class="dropdown-menu" aria-labelledby="dropAnimais">
                            <a class="dropdown-item" href="../animais/cadastro.php">Cadastro</a>
                            <a class="dropdown-item" href="../animais/consulta.php">Consulta</a>
                            <a class="dropdown-item" href="../animais/alteracao.php">Alteração</a>
                            <a class="dropdown-item" href="../animais/remocao.php">Remoção</a>
                        </div>
                    </li>

                    <li class="nav-item dropdown active">
                        <a class="nav-link dropdown-toggle" href="#" id="dropFuncionarios" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            Funcionários
                        </a>
                        <div class="dropdown-menu" aria-labelledby="dropFuncionarios">
                            <a class="dropdown-item" href="cadastro.php">Cadastro</a>
                            <a class="dropdown-item" href="consulta.php">Consulta</a>
                            <a class="dropdown-item active" href="alteracao.php">Alteração</a>
                            <a class="dropdown-item" href="remocao.php">Remoção</a>
                        </div>
                    </li>
                </ul>
            </div>
        </nav>
    </header>

    <main class="container my-5">

        <h1 class="cabecalho text-center mb-4">Alterar Dados do Funcionário</h1>

<?php if ($mensagem != "") { ?>
        <div class="alert alert-<?php echo $classe_alerta; ?>" role="alert"><?php echo h($mensagem); ?></div>
<?php } ?>
        <form method="get" action="alteracao.php" class="form-inline justify-content-center mb-4">
            <label for="busca" class="mr-2">Buscar por CPF:</label>
            <input type="text" id="busca" name="busca" class="form-control mr-2 mb-2 mb-sm-0"
                placeholder="Informe o CPF">
            <button type="submit" class="btn btn-secondary">Carregar Dados</button>
        </form>

<?php if ($r) { ?>
        <form name="formFuncionario" action="alteracao.php" method="post" onsubmit="return validarForm('formFuncionario')" style="margin: 0 auto; max-width: 600px; padding: 20px; border: 1px solid #050404; border-radius: 5px;">
            <input type="hidden" name="id" value="<?php echo h($r['id']); ?>">
            <fieldset>
                <legend>Editar Funcionário:</legend>
                <div id="erros"></div>
                <label for="nome">Nome:</label><br>
                <input type="text" id="nome" name="nome" class="form-control" required value="<?php echo h($r['nome']); ?>"><br>

                <label for="cpf">CPF:</label><br>
                <input type="text" id="cpf" name="cpf" class="form-control" required value="<?php echo h($r['cpf']); ?>"><br>

                <label for="rg">RG:</label><br>
                <input type="text" id="rg" name="rg" class="form-control" value="<?php echo h($r['rg']); ?>"><br>

                <label for="matricula">Matrícula:</label><br>
                <input type="text" id="matricula" name="matricula" class="form-control" value="<?php echo h($r['matricula']); ?>"><br>

                <label for="telefone">Telefone:</label><br>
                <input type="tel" id="telefone" name="telefone" class="form-control" value="<?php echo h($r['telefone']); ?>"><br>

                <label for="email">Email:</label><br>
                <input type="email" id="email" name="email" class="form-control" value="<?php echo h($r['email']); ?>"><br>

                <label for="data">Data de Nascimento:</label><br>
                <input type="date" id="data" name="data" class="form-control" value="<?php echo h($r['data_nascimento']); ?>"><br>

                <p>Gênero:</p>
                <input type="radio" id="masculino" name="sex" value="masculino" <?php if ($r['genero'] == 'masculino') echo 'checked'; ?>>
                <label for="masculino">Masculino</label><br>
                <input type="radio" id="feminino" name="sex" value="feminino" <?php if ($r['genero'] == 'feminino') echo 'checked'; ?>>
                <label for="feminino">Feminino</label><br>
                <input type="radio" id="outro" name="sex" value="outro" <?php if ($r['genero'] == 'outro') echo 'checked'; ?>>
                <label for="outro">Outro</label><br>

                <label for="tipocargo">Tipo de cargo:</label>
                <select name="tipocargo" id="tipocargo" class="form-control">
                    <option value="operacional" <?php if ($r['tipo_cargo'] == 'operacional') echo 'selected'; ?>>Operacional</option>
                    <option value="tatico" <?php if ($r['tipo_cargo'] == 'tatico') echo 'selected'; ?>>Tático</option>
                    <option value="estrategico" <?php if ($r['tipo_cargo'] == 'estrategico') echo 'selected'; ?>>Estratégico</option>
                </select><br>

                <label for="qualificacao">Qualificação:</label>
                <select name="qualificacao" id="qualificacao" class="form-control">
                    <option value="ensinofundamentalc" <?php if ($r['qualificacao'] == 'ensinofundamentalc') echo 'selected'; ?>>Ensino Fundamental - Completo</option>
                    <option value="ensinofundamentali" <?php if ($r['qualificacao'] == 'ensinofundamentali') echo 'selected'; ?>>Ensino Fundamental - Incompleto</option>
                    <option value="ensinomedioc" <?php if ($r['qualificacao'] == 'ensinomedioc') echo 'selected'; ?>>Ensino Médio - Completo</option>
                    <option value="ensinomedioi" <?php if ($r['qualificacao'] == 'ensinomedioi') echo 'selected'; ?>>Ensino Médio - Incompleto</option>
                    <option value="cursotecnico" <?php if ($r['qualificacao'] == 'cursotecnico') echo 'selected'; ?>>Curso Técnico</option>
                    <option value="ensinosuperior" <?php if ($r['qualificacao'] == 'ensinosuperior') echo 'selected'; ?>>Ensino Superior - Completo</option>
                    <option value="ensinosuperiori" <?php if ($r['qualificacao'] == 'ensinosuperiori') echo 'selected'; ?>>Ensino Superior - Incompleto</option>
                    <option value="posgraduacao" <?php if ($r['qualificacao'] == 'posgraduacao') echo 'selected'; ?>>Pós-Graduação</option>
                </select><br>

                <label for="quantidade">Carga horária semanal (entre 0-44):</label><br>
                <input type="number" id="quantidade" name="quantidade" class="form-control" min="0" max="44" value="<?php echo h($r['carga_horaria']); ?>"><br>

                <label for="message">Descrição do cargo:</label><br>
                <textarea name="message" id="message" rows="5" class="form-control"><?php echo h($r['descricao_cargo']); ?></textarea><br><br>

                <button type="submit" class="btn btn-warning btn-block">Salvar Alterações</button>
            </fieldset>
        </form>
<?php } ?>
    </main>
    <footer class="bg-dark text-white text-center py-3 mt-auto">
        <p class="mb-1">Suporte: <a href="mailto:ra@uem.br" class="text-light font-weight-bold">ra@uem.br</a></p>
        <p class="mb-0">Meu S/A - CNPJ: 00.000.000/0000-00</p>
        <small>&copy; 2026 MeuPetshop - Todos os direitos reservados</small>
    </footer>

    <!-- Bootstrap e dependências JS (apenas para o menu) -->
    <script src="https://code.jquery.com/jquery-3.3.1.slim.min.js" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.14.7/dist/umd/popper.min.js" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.3.1/dist/js/bootstrap.min.js" crossorigin="anonymous"></script>

    <script src="../js/validacao.js"></script>
</body>

</html>
