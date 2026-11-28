var obrigatorios = {
    formCliente: [["nome", "Nome"], ["cpf", "CPF"]],
    formAtendimento: [["atendimento", "Número do atendimento"], ["nomea", "Nome do animal"], ["nomet", "Nome do Tutor"], ["nomef", "Nome do Funcionário"], ["data", "Data do Atendimento"]],
    formAnimal: [["nome", "Nome do animal"], ["tutor", "Tutor"]],
    formFuncionario: [["nome", "Nome"], ["cpf", "CPF"]]
};


function validarForm(nomeForm) {
    var formulario = document.forms[nomeForm];
    var campos = obrigatorios[nomeForm];
    var erros = "";

    for (var i = 0; i < campos.length; i++) {
        var valor = formulario[campos[i][0]].value;
        if (valor == null || valor.trim() == "") {
            erros += "Preencha o campo: " + campos[i][1] + ".<br>";
        }
    }

    if (formulario["cpf"] != undefined) {
        var cpf = formulario["cpf"].value.replace(/[^0-9]/g, "");
        if (cpf != "" && cpf.length != 11) {
            erros += "O CPF deve ter 11 números.<br>";
        }
    }

    var divErros = document.getElementById("erros");
    if (erros != "") {
        divErros.innerHTML = '<div class="alert alert-danger">' + erros + '</div>';
        return false;
    }
    divErros.innerHTML = "";
    return true;
}

function filtrarTabela() {
    var termo = document.getElementById("filtro").value.toLowerCase();
    var linhas = document.querySelectorAll("#tabela-dados tbody tr");

    for (var i = 0; i < linhas.length; i++) {
        var texto = "";
        for (var j = 0; j < linhas[i].cells.length - 1; j++) {
            texto += linhas[i].cells[j].innerText + " ";
        }

        if (texto.toLowerCase().indexOf(termo) == -1) {
            linhas[i].style.display = "none";
        } else {
            linhas[i].style.display = "";
        }
    }
}
