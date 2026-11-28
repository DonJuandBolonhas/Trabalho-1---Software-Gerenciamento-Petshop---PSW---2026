# Trabalho-1---Software-Gerenciamento-Petshop---PSW---2026

## Instruções de instalação e execução

● ambiente(s) de desenvolvimento utilizado(s)

Editor de código foi utilizado o Vscode, para testar os códigos localmente PHP e para a persistência foi utilizado o XAMPP (Apache + MySQL). Depois passamos online para o Infinityfree.

● servidor web;

Apache com PHP 8.4.28 (versão do Infinityfree)

*o local foi PHP 8.0.30, mas não parece ter sofrido efeitos colaterais.

● sistema gerenciador de banco de dados;

MySQL, administrado pelo phpMyAdmin. O PHP acessa o banco pela extensão PDO.

● framework(s) e biblioteca(s):

Não foram utilizados frameworks, mas foram utilizadas as seguintes bibliotecas via CND: Bootstrap 4.3.1 (CSS e JS), jQuery 3.3.1 slim e Popper.js 1.14.7, usadas pelo Bootstrap para o layout e o menu. 

● instruções de instalação e execução;

InfinityFree:

Criar a conta e a hospedagem em infinityfree.com
 
 Em MySQL Databases, criar o banco (ele tem que ser criado direto no site) e anotar o servidor, o nome completo do banco (com prefixo), o usuário e a senha.

Abrir o phpMyAdmin, selecionar o banco e apertar onde está escrito “SQL”, vai abrir um espaço para digitar em que você pode copiar o código do arquivo sql, colar ali e executar em “go”. Confira as mensagens de sucesso.

Editar o conexao.php com os quatro dados anotados do passo 2, pode ser feito na sua IDE ou direto no editor da aba “File Manager” depois de subir os arquivos.

Abra o “File Manager” e suba os arquivos na pasta htdocs, não precisa subir a licença, o relatório (arquivo.pdf), o readme e nem o equipe.txt.. Ele permite importar todos os arquivos zipados também, caso opte por essa opção remova os arquivos acima citados.

Depois disso, está feito, pode voltar e apertar em “View Website”, que já estará funcionando. Além disso, existem 2 links complementares do youtube nas referências que podem ajudar a hospedar.

Local:

Instalar o XAMPP e iniciar o Apache e o MySQL

Copiar o projeto para a pasta htdocs do XAMPP (C:\xampp\htdocs\petshop)

Criar o banco petshop no phpMyAdmin local e importar o banco.sql

No conexao.php, usar “localhost”, “petshop”, “root” e “”(senha vazia)

Depois disso, está feito, só abrir abrir http://localhost/petshop/ 
