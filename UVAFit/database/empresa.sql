CREATE DATABASE IF NOT EXISTS empresa;
USE empresa;

CREATE TABLE IF NOT EXISTS produtos (
    id_prod INT PRIMARY KEY AUTO_INCREMENT,
    nome VARCHAR(75) NOT NULL,
    valor FLOAT NOT NULL,
    qtdestoque INT NOT NULL
);

CREATE TABLE IF NOT EXISTS novidades (
    id_nov INT PRIMARY KEY AUTO_INCREMENT,
    resumo VARCHAR(40) NOT NULL,
    descricao VARCHAR(200) NOT NULL
);

INSERT INTO produtos (nome, valor, qtdestoque) VALUES
('Plano Iniciante', 79.90, 20),
('Plano Performance', 129.90, 15),
('Plano Personal Premium', 199.90, 10);

INSERT INTO novidades (resumo, descricao) VALUES
('Hidratação diária', 'Beber água ao longo do dia melhora o desempenho no treino e auxilia na recuperação muscular.'),
('Alongamento', 'O alongamento antes e depois da atividade física ajuda na mobilidade e no bem-estar corporal.');
