USE techstore;

INSERT INTO categoria (nome, descricao)
SELECT 'Placas-mãe', 'Placas-mãe para montar e atualizar seu computador.'
WHERE NOT EXISTS (SELECT 1 FROM categoria WHERE LOWER(nome) = LOWER('Placas-mãe'));

INSERT INTO categoria (nome, descricao)
SELECT 'Processadores', 'CPUs para jogos, trabalho e produtividade.'
WHERE NOT EXISTS (SELECT 1 FROM categoria WHERE LOWER(nome) = LOWER('Processadores'));

INSERT INTO categoria (nome, descricao)
SELECT 'Fontes', 'Fontes de alimentação para seu setup.'
WHERE NOT EXISTS (SELECT 1 FROM categoria WHERE LOWER(nome) = LOWER('Fontes'));

INSERT INTO categoria (nome, descricao)
SELECT 'Gabinetes', 'Gabinetes para montagem e organização do computador.'
WHERE NOT EXISTS (SELECT 1 FROM categoria WHERE LOWER(nome) = LOWER('Gabinetes'));
