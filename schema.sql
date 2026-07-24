CREATE TABLE sala (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    nome       VARCHAR(100) NOT NULL,
    capacidade INT NOT NULL
);

CREATE TABLE reserva (
    id           INT AUTO_INCREMENT PRIMARY KEY,
    sala_id      INT NOT NULL,
    titulo       VARCHAR(150) NOT NULL,
    responsavel  VARCHAR(100) NOT NULL,
    inicio       DATETIME NOT NULL,
    fim          DATETIME NOT NULL,
    status       ENUM('confirmada','cancelada') NOT NULL DEFAULT 'confirmada',
    criado_em    DATETIME NOT NULL,
    CONSTRAINT fk_reserva_sala FOREIGN KEY (sala_id) REFERENCES sala(id)
);

-- Seed de dados de exemplo
INSERT INTO sala (nome, capacidade) VALUES 
('Sala de Reunião A', 10),
('Sala de Treinamento B', 30),
('Auditório', 100);