CREATE TABLE tecnicos (
    id SERIAL PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    especialidade VARCHAR(100) NOT NULL,
    ativo SMALLINT NOT NULL DEFAULT 1
);

ALTER TABLE chamados
ADD COLUMN tecnico_id INT NULL,
ADD CONSTRAINT fk_chamados_tecnico
    FOREIGN KEY (tecnico_id) REFERENCES tecnicos(id)
    ON DELETE SET NULL
    ON UPDATE CASCADE;