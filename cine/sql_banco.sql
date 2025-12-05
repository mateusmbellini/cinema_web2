CREATE DATABASE cine;
USE cine;

CREATE TABLE usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100),
    email VARCHAR(100) UNIQUE,
    senha VARCHAR(255)
);

CREATE TABLE filmes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    titulo VARCHAR(100),
    descricao TEXT
);

INSERT INTO filmes (titulo, descricao) VALUES
("O Telefone Preto 2", "Os irmãos Finney e Gwen lutando para sobreviver novamente, agora contra a presença fantasmagórica do Sequestrador."),
("Superbad", "A comédia adolescente de sucesso.");

CREATE TABLE sessoes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    filme_id INT,
    horario VARCHAR(50),
    linguagem VARCHAR(50),
    FOREIGN KEY (filme_id) REFERENCES filmes(id)
);

INSERT INTO sessoes (filme_id, horario, linguagem) VALUES
(1, "18:00", "Legendado"),
(1, "21:00", "Dublado"),
(2, "20:00", "Legendado");

CREATE TABLE assentos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    sessao_id INT,
    assento VARCHAR(5),
    ocupado TINYINT DEFAULT 0,
    FOREIGN KEY(sessao_id) REFERENCES sessoes(id)
);

SET @i = 1;
WHILE @i <= 3 DO
    SET @fila = 1;
    WHILE @fila <= 30 DO
        INSERT INTO assentos(sessao_id, assento) VALUES(@i, CONCAT("A", @fila));
        SET @fila = @fila + 1;
    END WHILE;
    SET @i = @i + 1;
END WHILE;