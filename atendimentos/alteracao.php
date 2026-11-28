<?php
header('Content-Type: text/html; charset=utf-8');
require("../conexao.php");

$mensagem = "";
$classe_alerta = "danger";
$r = false;

try {
    if (isset($_POST["id"])) {
        $id = $_POST["id"];
        $atendimento = isset($_POST["atendimento"]) ? trim($_POST["atendimento"]) : "";
        $atendimento = vazio_para_null($atendimento);
        $nomea = isset($_POST["nomea"]) ? trim($_POST["nomea"]) : "";
        $nomet = isset($_POST["nomet"]) ? trim($_POST["nomet"]) : "";
        $nomef = isset($_POST["nomef"]) ? trim($_POST["nomef"]) : "";
        $data = isset($_POST["data"]) ? trim($_POST["data"]) : "";
        $data = vazio_para_null($data);
        $message = isset($_POST["message"]) ? trim($_POST["message"]) : "";
        if ($atendimento == "") {
            $mensagem = "Por favor, informe: Número do atendimento.";
        } else if ($nomea == "") {
            $mensagem = "Por favor, informe: Nome do animal.";
        } else if ($nomet == "") {
            $mensagem = "Por favor, informe: Nome do Tutor.";
        } else if ($nomef == "") {
            $mensagem = "Por favor, informe: Nome do Funcionário.";
        } else if ($data == "") {
            $mensagem = "Por favor, informe: Data do Atendimento.";
        } else {
            $sql = $db->prepare("select id from atendimentos where numero_atendimento = ? and id <> ?");
            $sql->execute(array($atendimento, $id));
            if ($sql->fetch()) {
                $mensagem = "Já existe um registro com este número de atendimento.";
            } else {
                $sql = $db->prepare("update atendimentos set numero_atendimento = ?, nome_animal = ?, nome_tutor = ?, nome_funcionario = ?, data_atendimento = ?, anotacoes = ? where id = ?");
                $sql->execute(array($atendimento, $nomea, $nomet, $nomef, $data, $message, $id));
                $mensagem = "Atendimento alterado com sucesso!";
                $classe_alerta = "success";
            }
        }
        $sql = $db->prepare("select * from atendimentos where id = ?");
        $sql->execute(array($id));
        $r = $sql->fetch();
    } else if (isset($_GET["id"])) {
        $sql = $db->prepare("select * from atendimentos where id = ?");
        $sql->execute(array($_GET["id"]));
        $r = $sql->fetch();
        if (!$r) {
            $mensagem = "Atendimento não encontrado.";
        }
    } else if (isset($_GET["busca"])) {
        $busca = trim($_GET["busca"]);
        $sql = $db->prepare("select * from atendimentos where numero_atendimento = ?");
        $sql->execute(array($busca));
        $r = $sql->fetch();
        if (!$r) {
            $mensagem = "Atendimento não encontrado com o número do atendimento informado.";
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
    <title>Petshop - Alteração de Atendimento</title>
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

                    <li class="nav-item dropdown active">
                        <a class="nav-link dropdown-toggle" href="#" id="dropAtendimentos" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            Atendimentos
                        </a>
                        <div class="dropdown-menu" aria-labelledby="dropAtendimentos">
                            <a class="dropdown-item" href="cadastro.php">Cadastro</a>
                            <a class="dropdown-item" href="consulta.php">Consulta</a>
                            <a class="dropdown-item active" href="alteracao.php">Alteração</a>
                            <a class="dropdown-item" href="remocao.php">Remoção</a>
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

                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="dropFuncionarios" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            Funcionários
                        </a>
                        <div class="dropdown-menu" aria-labelledby="dropFuncionarios">
                            <a class="dropdown-item" href="../funcionarios/cadastro.php">Cadastro</a>
                            <a class="dropdown-item" href="../funcionarios/consulta.php">Consulta</a>
                            <a class="dropdown-item" href="../funcionarios/alteracao.php">Alteração</a>
                            <a class="dropdown-item" href="../funcionarios/remocao.php">Remoção</a>
                        </div>
                    </li>
                </ul>
            </div>
        </nav>
    </header>

    <main class="container my-5">

        <h1 class="cabecalho text-center mb-4">Alterar Dados do Atendimento</h1>

<?php if ($mensagem != "") { ?>
        <div class="alert alert-<?php echo $classe_alerta; ?>" role="alert"><?php echo h($mensagem); ?></div>
<?php } ?>
        <form method="get" action="alteracao.php" class="form-inline justify-content-center mb-4">
            <label for="busca" class="mr-2">Buscar por número do atendimento:</label>
            <input type="text" id="busca" name="busca" class="form-control mr-2 mb-2 mb-sm-0"
                placeholder="Informe o número do atendimento">
            <button type="submit" class="btn btn-secondary">Carregar Dados</button>
        </form>

<?php if ($r) { ?>
        <form name="formAtendimento" action="alteracao.php" method="post" onsubmit="return validarForm('formAtendimento')" style="margin: 0 auto; max-width: 600px; padding: 20px; border: 1px solid #050404; border-radius: 5px;">
            <input type="hidden" name="id" value="<?php echo h($r['id']); ?>">
            <fieldset>
                <legend>Editar Atendimento:</legend>
                <div id="erros"></div>
                <label for="atendimento">Número do atendimento:</label><br>
                <input type="number" id="atendimento" name="atendimento" class="form-control" required min="1" value="<?php echo h($r['numero_atendimento']); ?>"><br>

                <label for="nomea">Nome do animal:</label><br>
                <input type="text" id="nomea" name="nomea" class="form-control" required value="<?php echo h($r['nome_animal']); ?>"><br>

                <label for="nomet">Nome do Tutor:</label><br>
                <input type="text" id="nomet" name="nomet" class="form-control" required value="<?php echo h($r['nome_tutor']); ?>"><br>

                <label for="nomef">Nome do Funcionário:</label><br>
                <input type="text" id="nomef" name="nomef" class="form-control" required value="<?php echo h($r['nome_funcionario']); ?>"><br>

                <label for="data">Data do Atendimento:</label><br>
                <input type="date" id="data" name="data" class="form-control" required value="<?php echo h($r['data_atendimento']); ?>"><br>

                <label for="message">Anotações:</label><br>
                <textarea name="message" id="message" rows="5" class="form-control"><?php echo h($r['anotacoes']); ?></textarea><br><br>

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