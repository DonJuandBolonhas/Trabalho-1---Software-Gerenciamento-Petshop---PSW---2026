<?php
header('Content-Type: text/html; charset=utf-8');
require("../conexao.php");

$mensagem = "";
$classe_alerta = "danger";
$busca = isset($_GET["busca"]) ? trim($_GET["busca"]) : "";
$linhas = array();

try {
    if ($busca != "") {
        $termo = "%" . $busca . "%";
        $sql = $db->prepare("select * from atendimentos where numero_atendimento like ? or nome_animal like ? or nome_tutor like ? or nome_funcionario like ? order by numero_atendimento");
        $sql->execute(array($termo, $termo, $termo, $termo));
    } else {
        $sql = $db->prepare("select * from atendimentos order by numero_atendimento");
        $sql->execute();
    }
    $linhas = $sql->fetchAll();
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
    <title>Petshop - Consulta de Atendimentos</title>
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
                            <a class="dropdown-item active" href="consulta.php">Consulta</a>
                            <a class="dropdown-item" href="alteracao.php">Alteração</a>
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
        <h1 class="cabecalho text-center mb-4">Consulta de Atendimentos</h1>

<?php if ($mensagem != "") { ?>
        <div class="alert alert-<?php echo $classe_alerta; ?>" role="alert"><?php echo h($mensagem); ?></div>
<?php } ?>
        <form method="get" action="consulta.php" class="mb-4">
            <div class="form-row">
                <div class="col-md-8 mb-2">
                    <input type="text" class="form-control" id="filtro" name="busca" value="<?php echo h($busca); ?>"
                        placeholder="Filtrar por número, animal, tutor ou funcionário..." oninput="filtrarTabela()">
                </div>
                <div class="col-md-2 mb-2">
                    <button type="submit" class="btn btn-primary btn-block">Buscar</button>
                </div>
                <div class="col-md-2 mb-2">
                    <a href="consulta.php" class="btn btn-secondary btn-block">Limpar Filtro</a>
                </div>
            </div>
        </form>

        <div class="table-responsive">
            <table id="tabela-dados" class="table table-bordered table-striped table-hover">
                <thead class="thead-dark">
                    <tr>
                        <th>Nº</th>
                        <th>Animal</th>
                        <th>Tutor</th>
                        <th>Funcionário</th>
                        <th>Data</th>
                        <th class="text-center">Ações</th>
                    </tr>
                </thead>
                <tbody>
<?php if (count($linhas) == 0) { ?>
                    <tr><td colspan="6" class="text-center text-muted py-4">Nenhum registro encontrado.</td></tr>
<?php } else { ?>
<?php foreach ($linhas as $l) { ?>
                    <tr>
                        <td><strong><?php echo fmt($l['numero_atendimento']); ?></strong></td>
                        <td><?php echo fmt($l['nome_animal']); ?></td>
                        <td><?php echo fmt($l['nome_tutor']); ?></td>
                        <td><?php echo fmt($l['nome_funcionario']); ?></td>
                        <td><?php echo fmt($l['data_atendimento']); ?></td>
                        <td class="text-center">
                            <a href="alteracao.php?id=<?php echo h($l['id']); ?>" class="btn btn-sm btn-warning mr-1">Editar</a>
                            <a href="remocao.php?id=<?php echo h($l['id']); ?>" class="btn btn-sm btn-danger">Excluir</a>
                        </td>
                    </tr>
<?php } ?>
<?php } ?>
                </tbody>
            </table>
        </div>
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
