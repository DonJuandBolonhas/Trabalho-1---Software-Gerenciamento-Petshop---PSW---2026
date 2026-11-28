<?php
header('Content-Type: text/html; charset=utf-8');
require("conexao.php");

try {
    $clientes = $db->query("select * from clientes order by id")->fetchAll();
    $atendimentos = $db->query("select * from atendimentos order by id")->fetchAll();
    $animais = $db->query("select * from animais order by id")->fetchAll();
    $funcionarios = $db->query("select * from funcionarios order by id")->fetchAll();
} catch (PDOException $ex) {
    exit("Erro ao consultar o banco: " . $ex->getMessage());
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

    <link rel="stylesheet" type="text/css" href="css/styles.css">
    <link rel="icon" type="image/x-icon" href="imagens/favicon.png">
    <title>Petshop - MEU - Gerenciamento</title>
</head>

<body class="d-flex flex-column min-vh-100">
    <header>
        <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
            <a class="navbar-brand" href="index.php">
                <img src="imagens/favicon.png" width="40" height="40" alt="Logo Meu Petshop" class="d-inline-block align-top mr-2">
            </a>

            <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNavDropdown" aria-controls="navbarNavDropdown" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNavDropdown">
                <ul class="navbar-nav mr-auto">
                    <li class="nav-item active">
                        <a class="nav-link" href="index.php">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="sobre.html">Sobre</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="contato.html">Contato</a>
                    </li>

                    <!-- Dropdowns (Sequência: Clientes, Atendimentos, Animais, Funcionários) -->
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="dropClientes" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            Clientes
                        </a>
                        <div class="dropdown-menu" aria-labelledby="dropClientes">
                            <a class="dropdown-item" href="clientes/cadastro.php">Cadastro</a>
                            <a class="dropdown-item" href="clientes/consulta.php">Consulta</a>
                            <a class="dropdown-item" href="clientes/alteracao.php">Alteração</a>
                            <a class="dropdown-item" href="clientes/remocao.php">Remoção</a>
                        </div>
                    </li>

                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="dropAtendimentos" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            Atendimentos
                        </a>
                        <div class="dropdown-menu" aria-labelledby="dropAtendimentos">
                            <a class="dropdown-item" href="atendimentos/cadastro.php">Cadastro</a>
                            <a class="dropdown-item" href="atendimentos/consulta.php">Consulta</a>
                            <a class="dropdown-item" href="atendimentos/alteracao.php">Alteração</a>
                            <a class="dropdown-item" href="atendimentos/remocao.php">Remoção</a>
                        </div>
                    </li>

                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="dropAnimais" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            Animais
                        </a>
                        <div class="dropdown-menu" aria-labelledby="dropAnimais">
                            <a class="dropdown-item" href="animais/cadastro.php">Cadastro</a>
                            <a class="dropdown-item" href="animais/consulta.php">Consulta</a>
                            <a class="dropdown-item" href="animais/alteracao.php">Alteração</a>
                            <a class="dropdown-item" href="animais/remocao.php">Remoção</a>
                        </div>
                    </li>

                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="dropFuncionarios" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            Funcionários
                        </a>
                        <div class="dropdown-menu" aria-labelledby="dropFuncionarios">
                            <a class="dropdown-item" href="funcionarios/cadastro.php">Cadastro</a>
                            <a class="dropdown-item" href="funcionarios/consulta.php">Consulta</a>
                            <a class="dropdown-item" href="funcionarios/alteracao.php">Alteração</a>
                            <a class="dropdown-item" href="funcionarios/remocao.php">Remoção</a>
                        </div>
                    </li>
                </ul>
            </div>
        </nav>
    </header>

    <main class="container-fluid my-5 px-4">
        <h1 id="titulo" class="text-center mb-4">Relatório Geral do Banco de Dados</h1>

        <!-- 1. ENTIDADE: CLIENTES -->
        <section class="card shadow-sm mb-5">
            <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                <h2 class="h5 mb-0">1. Clientes</h2>
                <span class="badge badge-light" id="badge-clientes"><?php echo count($clientes); ?> registros</span>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-bordered table-striped table-hover mb-0 text-nowrap">
                        <thead class="thead-light">
                            <tr>
                                <th>ID</th>
                                <th>Nome</th>
                                <th>CPF</th>
                                <th>RG</th>
                                <th>Telefone</th>
                                <th>E-mail</th>
                                <th>Data Nasc.</th>
                                <th>Gênero</th>
                                <th>Cidade</th>
                                <th>Propaganda E-mail</th>
                                <th>Propaganda WhatsApp</th>
                                <th>Qtd. Pets</th>
                                <th>Logradouro</th>
                                <th>Anotações</th>
                            </tr>
                        </thead>
                        <tbody>
<?php if (count($clientes) == 0) { ?>
                            <tr><td colspan="14" class="text-center text-muted py-3">Nenhum registro cadastrado.</td></tr>
<?php } else { ?>
<?php foreach ($clientes as $l) { ?>
                            <tr>
                                <td><?php echo fmt($l['id']); ?></td>
                                <td><strong><?php echo fmt($l['nome']); ?></strong></td>
                                <td><?php echo fmt($l['cpf']); ?></td>
                                <td><?php echo fmt($l['rg']); ?></td>
                                <td><?php echo fmt($l['telefone']); ?></td>
                                <td><?php echo fmt($l['email']); ?></td>
                                <td><?php echo fmt($l['data_nascimento']); ?></td>
                                <td><?php echo fmt($l['genero']); ?></td>
                                <td><?php echo fmt($l['cidade']); ?></td>
                                <td><?php echo $l['propaganda_email'] ? 'Sim' : 'Não'; ?></td>
                                <td><?php echo $l['propaganda_whatsapp'] ? 'Sim' : 'Não'; ?></td>
                                <td><?php echo fmt($l['qtd_pets']); ?></td>
                                <td><?php echo fmt($l['logradouro']); ?></td>
                                <td><?php echo fmt($l['anotacoes']); ?></td>
                            </tr>
<?php } ?>
<?php } ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </section>

        <!-- 2. ENTIDADE: ATENDIMENTOS -->
        <section class="card shadow-sm mb-5">
            <div class="card-header bg-success text-white d-flex justify-content-between align-items-center">
                <h2 class="h5 mb-0">2. Atendimentos</h2>
                <span class="badge badge-light" id="badge-atendimentos"><?php echo count($atendimentos); ?> registros</span>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-bordered table-striped table-hover mb-0 text-nowrap">
                        <thead class="thead-light">
                            <tr>
                                <th>ID / Nº Atendimento</th>
                                <th>Animal</th>
                                <th>Tutor</th>
                                <th>Funcionário</th>
                                <th>Data Atendimento</th>
                                <th>Anotações</th>
                            </tr>
                        </thead>
                        <tbody>
<?php if (count($atendimentos) == 0) { ?>
                            <tr><td colspan="6" class="text-center text-muted py-3">Nenhum registro cadastrado.</td></tr>
<?php } else { ?>
<?php foreach ($atendimentos as $l) { ?>
                            <tr>
                                <td><?php echo fmt($l['numero_atendimento']); ?></td>
                                <td><?php echo fmt($l['nome_animal']); ?></td>
                                <td><?php echo fmt($l['nome_tutor']); ?></td>
                                <td><?php echo fmt($l['nome_funcionario']); ?></td>
                                <td><?php echo fmt($l['data_atendimento']); ?></td>
                                <td><?php echo fmt($l['anotacoes']); ?></td>
                            </tr>
<?php } ?>
<?php } ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </section>

        <!-- 3. ENTIDADE: ANIMAIS -->
        <section class="card shadow-sm mb-5">
            <div class="card-header bg-warning text-dark d-flex justify-content-between align-items-center">
                <h2 class="h5 mb-0">3. Animais</h2>
                <span class="badge badge-dark" id="badge-animais"><?php echo count($animais); ?> registros</span>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-bordered table-striped table-hover mb-0 text-nowrap">
                        <thead class="thead-light">
                            <tr>
                                <th>ID</th>
                                <th>Nome</th>
                                <th>Tutor</th>
                                <th>CPF Tutor</th>
                                <th>SinPatinhas</th>
                                <th>Peso</th>
                                <th>Altura (cm)</th>
                                <th>Espécie</th>
                                <th>Gênero</th>
                                <th>Data Nasc.</th>
                                <th>Microchip</th>
                                <th>Anotações</th>
                            </tr>
                        </thead>
                        <tbody>
<?php if (count($animais) == 0) { ?>
                            <tr><td colspan="12" class="text-center text-muted py-3">Nenhum registro cadastrado.</td></tr>
<?php } else { ?>
<?php foreach ($animais as $l) { ?>
                            <tr>
                                <td><?php echo fmt($l['id']); ?></td>
                                <td><strong><?php echo fmt($l['nome']); ?></strong></td>
                                <td><?php echo fmt($l['tutor']); ?></td>
                                <td><?php echo fmt($l['cpf_tutor']); ?></td>
                                <td><?php echo fmt($l['rg_animal']); ?></td>
                                <td><?php echo fmt($l['peso']); ?></td>
                                <td><?php echo fmt($l['altura']); ?></td>
                                <td><?php echo fmt($l['especie']); ?></td>
                                <td><?php echo fmt($l['genero']); ?></td>
                                <td><?php echo fmt($l['data_nascimento']); ?></td>
                                <td><?php echo $l['microchip'] ? 'Sim' : 'Não'; ?></td>
                                <td><?php echo fmt($l['anotacoes']); ?></td>
                            </tr>
<?php } ?>
<?php } ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </section>

        <!-- 4. ENTIDADE: FUNCIONÁRIOS -->
        <section class="card shadow-sm mb-5">
            <div class="card-header bg-info text-white d-flex justify-content-between align-items-center">
                <h2 class="h5 mb-0">4. Funcionários</h2>
                <span class="badge badge-light" id="badge-funcionarios"><?php echo count($funcionarios); ?> registros</span>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-bordered table-striped table-hover mb-0 text-nowrap">
                        <thead class="thead-light">
                            <tr>
                                <th>ID</th>
                                <th>Nome</th>
                                <th>CPF</th>
                                <th>RG</th>
                                <th>Matrícula</th>
                                <th>Telefone</th>
                                <th>E-mail</th>
                                <th>Data Nasc.</th>
                                <th>Gênero</th>
                                <th>Cargo</th>
                                <th>Qualificação</th>
                                <th>Carga Horária</th>
                                <th>Descrição Cargo</th>
                            </tr>
                        </thead>
                        <tbody>
<?php if (count($funcionarios) == 0) { ?>
                            <tr><td colspan="13" class="text-center text-muted py-3">Nenhum registro cadastrado.</td></tr>
<?php } else { ?>
<?php foreach ($funcionarios as $l) { ?>
                            <tr>
                                <td><?php echo fmt($l['id']); ?></td>
                                <td><strong><?php echo fmt($l['nome']); ?></strong></td>
                                <td><?php echo fmt($l['cpf']); ?></td>
                                <td><?php echo fmt($l['rg']); ?></td>
                                <td><?php echo fmt($l['matricula']); ?></td>
                                <td><?php echo fmt($l['telefone']); ?></td>
                                <td><?php echo fmt($l['email']); ?></td>
                                <td><?php echo fmt($l['data_nascimento']); ?></td>
                                <td><?php echo fmt($l['genero']); ?></td>
                                <td><?php echo fmt($l['tipo_cargo']); ?></td>
                                <td><?php echo fmt($l['qualificacao']); ?></td>
                                <td><?php echo fmt($l['carga_horaria']); ?></td>
                                <td><?php echo fmt($l['descricao_cargo']); ?></td>
                            </tr>
<?php } ?>
<?php } ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </section>

        <!-- Cards dos Criadores -->
        <h2 class="h4 text-center mb-3">Desenvolvedores</h2>
        <div class="row text-center">
            <div class="col-md-6 mb-3">
                <div class="card p-3 shadow-sm">
                    <h3>Pablo</h3>
                    <p class="mb-0">Desenvolvedor / Integrante do Projeto</p>
                </div>
            </div>
            <div class="col-md-6 mb-3">
                <div class="card p-3 shadow-sm">
                    <h3>Denilson</h3>
                    <p class="mb-0">Desenvolvedor / Integrante do Projeto</p>
                </div>
            </div>
        </div>
    </main>

    <footer class="bg-dark text-white text-center py-3 mt-auto">
        <p class="mb-1">Suporte: <a href="mailto:ra@uem.br" class="text-light font-weight-bold">ra@uem.br</a></p>
        <p class="mb-0">Meu S/A - CNPJ: 00.000.000/0000-00</p>
        <small>&copy; 2026 MeuPetshop - Todos os direitos reservados</small>
    </footer>

    <script src="https://code.jquery.com/jquery-3.3.1.slim.min.js" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.14.7/dist/umd/popper.min.js" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.3.1/dist/js/bootstrap.min.js" crossorigin="anonymous"></script>

</body>

</html>
