-- sem CREATE SCHEMA pq o banco é criado no próprio site.
CREATE TABLE clientes (
    id                  INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
    nome                VARCHAR(80) NOT NULL,
    cpf                 VARCHAR(20) NOT NULL UNIQUE,
    rg                  VARCHAR(20),
    telefone            VARCHAR(20),
    email               VARCHAR(80),
    data_nascimento     DATE,
    genero              VARCHAR(15) ,
    cidade              VARCHAR(80),
    propaganda_email    TINYINT(1) NOT NULL DEFAULT 0,
    propaganda_whatsapp TINYINT(1) NOT NULL DEFAULT 0,
    qtd_pets            INT DEFAULT 0,
    logradouro          VARCHAR(80),
    anotacoes           VARCHAR(400),
    criado_em           TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE animais (
    id              INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
    nome            VARCHAR(80) NOT NULL,
    tutor           VARCHAR(80) NOT NULL,
    cpf_tutor       VARCHAR(20),
    rg_animal       VARCHAR(30),
    peso            VARCHAR(20),
    altura          DECIMAL(8,2),
    especie         VARCHAR(80),
    genero          VARCHAR(20),
    data_nascimento DATE,
    microchip       TINYINT(1) NOT NULL DEFAULT 0,
    anotacoes       VARCHAR(400),
    criado_em       TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE funcionarios (
    id              INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
    nome            VARCHAR(80) NOT NULL,
    cpf             VARCHAR(20)  NOT NULL UNIQUE,
    rg              VARCHAR(20),
    matricula       VARCHAR(30),
    telefone        VARCHAR(20),
    email           VARCHAR(80),
    data_nascimento DATE,
    genero          VARCHAR(15),
    tipo_cargo      VARCHAR(15),
    qualificacao    VARCHAR(40),
    carga_horaria   INT,
    descricao_cargo VARCHAR(400),
    criado_em       TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE atendimentos (
    id                 INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
    numero_atendimento INT NOT NULL UNIQUE,
    nome_animal        VARCHAR(80) NOT NULL,
    nome_tutor         VARCHAR(80) NOT NULL,
    nome_funcionario   VARCHAR(80),
    data_atendimento   DATE,
    anotacoes          VARCHAR(400),
    criado_em          TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
);
