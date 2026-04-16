-- Script SQL para o sistema "Destino Certo Turismo"
-- Versão melhorada com validações e campos adicionais

CREATE DATABASE IF NOT EXISTS destino_certo;
USE destino_certo;

-- Tabela de Clientes
CREATE TABLE IF NOT EXISTS clientes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    senha VARCHAR(255) NOT NULL,
    telefone VARCHAR(20),
    cpf VARCHAR(14) UNIQUE,
    data_nascimento DATE,
    data_cadastro TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    is_admin TINYINT(1) DEFAULT 0
);

-- Tabela de Pacotes de Viagem
CREATE TABLE IF NOT EXISTS pacotes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    destino VARCHAR(100) NOT NULL,
    descricao TEXT NOT NULL,
    preco DECIMAL(10,2) NOT NULL,
    data_inicio DATE NOT NULL,
    data_fim DATE NOT NULL,
    vagas INT NOT NULL DEFAULT 10,
    categoria VARCHAR(50) DEFAULT 'nacional',
    imagem VARCHAR(255),
    ativo TINYINT(1) DEFAULT 1,
    data_criacao TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT chk_datas CHECK (data_fim >= data_inicio),
    CONSTRAINT chk_preco CHECK (preco > 0),
    CONSTRAINT chk_vagas CHECK (vagas >= 0)
);

-- Tabela de Reservas
CREATE TABLE IF NOT EXISTS reservas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    cliente_id INT NOT NULL,
    pacote_id INT NOT NULL,
    num_passageiros INT NOT NULL DEFAULT 1,
    valor_total DECIMAL(10,2) NOT NULL,
    observacoes TEXT,
    data_reserva TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    status ENUM('pendente','confirmada','cancelada') DEFAULT 'pendente',
    FOREIGN KEY (cliente_id) REFERENCES clientes(id) ON DELETE CASCADE,
    FOREIGN KEY (pacote_id) REFERENCES pacotes(id) ON DELETE CASCADE,
    CONSTRAINT chk_passageiros CHECK (num_passageiros >= 1)
);

-- Admin padrão (senha: admin123)
INSERT INTO clientes (nome, email, senha, telefone, is_admin) VALUES
('Administrador', 'admin@destinocerto.com',
 '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi',
 '(11) 99999-9999', 1);

-- Pacotes de exemplo (imagem vazia; adicione via painel admin)
INSERT INTO pacotes (destino, descricao, preco, data_inicio, data_fim, vagas, categoria, imagem) VALUES
('Rio de Janeiro', 'Pacote completo com Cristo Redentor, Pão de Açúcar, praias de Copacabana e Ipanema. Inclui hospedagem e café da manhã.', 1500.00, '2025-06-10', '2025-06-15', 15, 'nacional', ''),
('Gramado - Serra Gaúcha', 'Natal Luz e passeios pelas serras gaúchas. Mini Mundo, Lago Negro e gastronomia típica. Inclui transfer e café colonial.', 2200.00, '2025-12-01', '2025-12-07', 10, 'nacional', ''),
('Porto de Galinhas', 'Praias paradisíacas, mergulho em piscinas naturais e passeio de jangada. Hospedagem em resort all-inclusive.', 1800.00, '2025-09-15', '2025-09-22', 20, 'nacional', ''),
('Lisboa, Portugal', 'Conheça a capital portuguesa: Belém, Sintra, Alfama e muito bacalhau. Inclui voo e hospedagem 4 estrelas.', 5900.00, '2025-10-05', '2025-10-14', 8, 'internacional', ''),
('Cancún, México', 'Praias de areia branca, ruínas maias de Chichén Itzá e vida noturna agitada. Resort 5 estrelas all-inclusive.', 7800.00, '2025-07-20', '2025-07-28', 12, 'internacional', '');
