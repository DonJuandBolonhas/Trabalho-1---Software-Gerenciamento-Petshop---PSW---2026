<?php
header('Content-Type: text/html; charset=utf-8');
require("../conexao.php");

$mensagem = "";
$classe_alerta = "danger";
$r = false;

try {
    if (isset($_POST["id"])) {
        $sql = $db->prepare("delete from atendimentos where id = ?");
        $sql->execute(array($_POST["id"]));
        if ($sql->rowCount() > 0) {
            $mensagem = "Atendimento removido com sucesso!";
            $classe_alerta = "success";
        } else {
            $mensagem = "Atendimento não encontrado.";
        }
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
    <title>Petshop - Remoção de Atendimento</title>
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
                            <a class="dropdown-item" href="alteracao.php">Alteração</a>
                            <a class="dropdown-item active" href="remocao.php">Remoção</a>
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
        <h1 class="cabecalho text-center mb-4">Remoção de Atendimento</h1>

<?php if ($mensagem != "") { ?>
        <div class="alert alert-<?php echo $classe_alerta; ?>" role="alert"><?php echo h($mensagem); ?></div>
<?php } ?>
        <form method="get" action="remocao.php" class="form-inline justify-content-center mb-4">
            <label for="busca" class="mr-2">Buscar pelo número do atendimento:</label>
            <input type="text" id="busca" name="busca" class="form-control mr-2 mb-2 mb-sm-0"
                placeholder="Informe o número do atendimento">
            <button type="submit" class="btn btn-danger">Buscar</button>
        </form>

<?php if ($r) { ?>
        <div class="card" style="max-width: 600px; margin: 0 auto;">
            <div class="card-header bg-danger text-white">Dados do atendimento a ser removido</div>
            <div class="card-body">
                <p><strong>Nº do Atendimento:</strong> <?php echo fmt($r['numero_atendimento']); ?></p>
                <p><strong>Animal:</strong> <?php echo fmt($r['nome_animal']); ?></p>
                <p><strong>Tutor:</strong> <?php echo fmt($r['nome_tutor']); ?></p>
                <p><strong>Funcionário:</strong> <?php echo fmt($r['nome_funcionario']); ?></p>
                <p><strong>Data:</strong> <?php echo fmt($r['data_atendimento']); ?></p>
                <form action="remocao.php" method="post"
                    onsubmit="return confirm('Tem certeza de que deseja excluir permanentemente este registro?');">
                    <input type="hidden" name="id" value="<?php echo h($r['id']); ?>">
                    <button type="submit" class="btn btn-danger btn-block">Confirmar e Excluir</button>
                </form>
            </div>
        </div>
<?php } else if ($mensagem == "") { ?>
        <div class="alert alert-secondary text-center">
            Informe o número do atendimento acima (ou acesse pela Consulta) para selecionar o registro a ser removido.
        </div>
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
