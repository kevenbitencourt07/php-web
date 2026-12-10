USE empresa;

CREATE TABLE departamentos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR (100),
    responsavel VARCHAR (100),
    qnt_funcionarios INT
);

SELECT * FROM departamentos;

INSERT INTO departamentos (nome, responsavel, qnt_funcionarios) VALUES
('RH', 'Cristiane', 8),
('Administração', 'Fideles', 12),
('Segurança', 'Santana', 10),
('Conservação', 'Renata', 27),
('Financeiro', 'Carlos', 8);

CREATE TABLE clientes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR (100),
    qnt_compras INT
);

INSERT INTO clientes (nome, qnt_compras) VALUES
('Catharina', 9),
('Gabryel', 3),
('Samuel', 11),
('Felipe', 67),
('Lucas', 5),
('Caio', 1),
('Julia', 16),
('Carol', 42);

SELECT * FROM clientes;

CREATE TABLE funcionarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100),
    departamento VARCHAR(100),
    funcao VARCHAR(100)
);

INSERT INTO funcionarios (nome, departamento, funcao) VALUES
('Cristiane', 'RH', 'Gerente de Recursos Humanos'),
('Juliana', 'RH', 'Analista de RH'),
('Mariana', 'RH', 'Assistente de RH'),
('Rafael', 'RH', 'Recrutador'),

('Fideles', 'Administração', 'Gerente Administrativo'),
('Roberto', 'Administração', 'Assistente Administrativo'),
('Amanda', 'Administração', 'Auxiliar Administrativo'),
('Lucas', 'Administração', 'Analista Administrativo'),

('Santana', 'Segurança', 'Supervisor de Segurança'),
('Marcos', 'Segurança', 'Vigilante'),
('André', 'Segurança', 'Vigilante'),
('Paulo', 'Segurança', 'Técnico de Segurança'),

('Renata', 'Conservação', 'Supervisora de Conservação'),
('Fernanda', 'Conservação', 'Auxiliar de Limpeza'),
('Beatriz', 'Conservação', 'Auxiliar de Conservação'),
('Eduardo', 'Conservação', 'Jardineiro'),

('Carlos', 'Financeiro', 'Gerente Financeiro'),
('Patrícia', 'Financeiro', 'Analista Financeira'),
('Gabriel', 'Financeiro', 'Assistente Financeiro'),
('Camila', 'Financeiro', 'Auxiliar Financeira');

SELECT * FROM funcionarios;
