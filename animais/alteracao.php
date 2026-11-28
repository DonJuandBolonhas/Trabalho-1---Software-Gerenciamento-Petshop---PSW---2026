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
        $tutor = isset($_POST["tutor"]) ? trim($_POST["tutor"]) : "";
        $cpftutor = isset($_POST["cpftutor"]) ? trim($_POST["cpftutor"]) : "";
        $rganimal = isset($_POST["rganimal"]) ? trim($_POST["rganimal"]) : "";
        $peso = isset($_POST["peso"]) ? trim($_POST["peso"]) : "";
        $altura = isset($_POST["altura"]) ? trim($_POST["altura"]) : "";
        $altura = vazio_para_null($altura);
        $especie = isset($_POST["especie"]) ? trim($_POST["especie"]) : "";
        $sex = isset($_POST["sex"]) ? trim($_POST["sex"]) : "";
        $data = isset($_POST["data"]) ? trim($_POST["data"]) : "";
        $data = vazio_para_null($data);
        $micro = isset($_POST["micro"]) ? 1 : 0;
        $message = isset($_POST["message"]) ? trim($_POST["message"]) : "";
        if ($nome == "") {
            $mensagem = "Por favor, informe: Nome do animal.";
        } else if ($tutor == "") {
            $mensagem = "Por favor, informe: Tutor.";
        } else {
            $sql = $db->prepare("update animais set nome = ?, tutor = ?, cpf_tutor = ?, rg_animal = ?, peso = ?, altura = ?, especie = ?, genero = ?, data_nascimento = ?, microchip = ?, anotacoes = ? where id = ?");
            $sql->execute(array($nome, $tutor, $cpftutor, $rganimal, $peso, $altura, $especie, $sex, $data, $micro, $message, $id));
            $mensagem = "Animal alterado com sucesso!";
            $classe_alerta = "success";
        }
        $sql = $db->prepare("select * from animais where id = ?");
        $sql->execute(array($id));
        $r = $sql->fetch();
    } else if (isset($_GET["id"])) {
        $sql = $db->prepare("select * from animais where id = ?");
        $sql->execute(array($_GET["id"]));
        $r = $sql->fetch();
        if (!$r) {
            $mensagem = "Animal não encontrado.";
        }
    } else if (isset($_GET["busca"])) {
        $busca = trim($_GET["busca"]);
        $sql = $db->prepare("select * from animais where id = ?");
        $sql->execute(array($busca));
        $r = $sql->fetch();
        if (!$r) {
            $mensagem = "Animal não encontrado com o ID informado.";
        }
    }
} catch (PDOException $ex) {
    exit("Erro ao acessar ao banco: " . $ex->getMessage());
}
?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta name="keywords" content="pet, petshop, trabalhonota10">
    <meta name="description" content="Trabalho sobre 'Gerenciamento de Petshop' para demonstrar conhecimentos sobre HTML, CSS e JS">
    <meta charset="UTF-8">
    <meta name="author" content="Denilson P.M., Pablo F.S.L.">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.3.1/dist/css/bootstrap.min.css"
        integrity="sha384-ggOyR0iXCbMQv3Xipma34MD+dH/1fQ784/j6cY/iJTQUOhcWr7x9JvoRxT2MZw1T" crossorigin="anonymous">

    <link rel="stylesheet" type="text/css" href="../css/styles.css">
    <link rel="icon" type="image/x-icon" href="../imagens/favicon.png">
    <title>Petshop - Alteração de Animal</title>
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

                    <li class="nav-item dropdown active">
                        <a class="nav-link dropdown-toggle" href="#" id="dropAnimais" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            Animais
                        </a>
                        <div class="dropdown-menu" aria-labelledby="dropAnimais">
                            <a class="dropdown-item" href="cadastro.php">Cadastro</a>
                            <a class="dropdown-item" href="consulta.php">Consulta</a>
                            <a class="dropdown-item active" href="alteracao.php">Alteração</a>
                            <a class="dropdown-item" href="remocao.php">Remoção</a>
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

        <h1 class="cabecalho text-center mb-4">Alterar Dados do Animal</h1>

<?php if ($mensagem != "") { ?>
        <div class="alert alert-<?php echo $classe_alerta; ?>" role="alert"><?php echo h($mensagem); ?></div>
<?php } ?>
        <form method="get" action="alteracao.php" class="form-inline justify-content-center mb-4">
            <label for="busca" class="mr-2">Buscar por ID:</label>
            <input type="text" id="busca" name="busca" class="form-control mr-2 mb-2 mb-sm-0"
                placeholder="Informe o ID do animal">
            <button type="submit" class="btn btn-secondary">Carregar Dados</button>
        </form>

<?php if ($r) { ?>
        <form name="formAnimal" action="alteracao.php" method="post" onsubmit="return validarForm('formAnimal')" style="margin: 0 auto; max-width: 600px; padding: 20px; border: 1px solid #050404; border-radius: 5px;">
            <input type="hidden" name="id" value="<?php echo h($r['id']); ?>">
            <fieldset>
                <legend>Editar Animal:</legend>
                <div id="erros"></div>
                <label for="nome">Nome do animal:</label><br>
                <input type="text" id="nome" name="nome" class="form-control" required value="<?php echo h($r['nome']); ?>"><br>

                <label for="tutor">Tutor:</label><br>
                <input type="text" id="tutor" name="tutor" class="form-control" required value="<?php echo h($r['tutor']); ?>"><br>

                <label for="cpftutor">CPF - Tutor:</label><br>
                <input type="text" id="cpftutor" name="cpftutor" class="form-control" value="<?php echo h($r['cpf_tutor']); ?>"><br>

                <label for="rganimal">SinPatinhas (caso tenha):</label><br>
                <input type="text" id="rganimal" name="rganimal" class="form-control" value="<?php echo h($r['rg_animal']); ?>"><br>

                <label for="peso">Peso:</label><br>
                <input type="text" id="peso" name="peso" class="form-control" value="<?php echo h($r['peso']); ?>"><br>

                <label for="altura">Altura (em cm):</label><br>
                <input type="number" id="altura" name="altura" class="form-control" min="0" step="any" value="<?php echo h($r['altura']); ?>"><br>

                <label for="especie">Espécie:</label><br>
                <input type="text" id="especie" name="especie" class="form-control" value="<?php echo h($r['especie']); ?>"><br>

                <p>Gênero:</p>
                <input type="radio" id="macho" name="sex" value="macho" <?php if ($r['genero'] == 'macho') echo 'checked'; ?>>
                <label for="macho">Macho</label><br>
                <input type="radio" id="femea" name="sex" value="femea" <?php if ($r['genero'] == 'femea') echo 'checked'; ?>>
                <label for="femea">Fêmea</label><br>

                <label for="data">Data de Nascimento:</label><br>
                <input type="date" id="data" name="data" class="form-control" value="<?php echo h($r['data_nascimento']); ?>"><br>

                <input type="checkbox" id="micro" name="micro" value="sim" <?php if ($r['microchip'] == 1) echo 'checked'; ?>>
                <label for="micro">Possui microchip.</label><br><br>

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

    <script src="https://code.jquery.com/jquery-3.3.1.slim.min.js" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.14.7/dist/umd/popper.min.js" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.3.1/dist/js/bootstrap.min.js" crossorigin="anonymous"></script>
    <script src="../js/validacao.js"></script>

</body>

</html>