# Destino Certo Turismo - Sistema de Agência de Viagens

Este é um sistema web completo para uma agência de viagens, desenvolvido em PHP puro e MySQL. O projeto foi estruturado para ser simples, funcional e organizado, ideal para fins escolares e de aprendizado.

## 🚀 Funcionalidades

### 👥 Sistema de Usuários
- Cadastro de clientes com validação.
- Login e logout seguro com sessões PHP.
- Diferenciação entre Cliente e Administrador.

### 📦 Pacotes de Viagem
- Listagem dinâmica de pacotes na página inicial.
- Filtro de busca por destino (Extra).
- Página de detalhes com informações completas.
- Gerenciamento completo pelo painel administrativo (CRUD).
- Upload de imagens para os pacotes (Extra).

### 📅 Sistema de Reservas
- Clientes logados podem reservar pacotes.
- Acompanhamento de reservas na área do cliente.
- Cancelamento de reservas pendentes pelo cliente.
- Painel administrativo para gerenciar todas as reservas e alterar status (pendente, confirmada, cancelada).

## 🛠️ Tecnologias Utilizadas
- **Linguagem:** PHP 8.x (Sem frameworks)
- **Banco de Dados:** MySQL (Utilizando PDO para segurança)
- **Interface:** HTML5, CSS3 (Layout Responsivo) e JavaScript

## 📂 Estrutura de Pastas
```text
/projeto
  ├── /admin           # Área administrativa (dashboard, pacotes, reservas)
  ├── /css             # Estilos do sistema
  ├── /js              # Scripts JavaScript
  ├── /sistema         # Conexão com banco e controle de sessões
  ├── /uploads         # Imagens dos pacotes de viagem
  ├── index.php        # Página inicial
  ├── login.php        # Tela de acesso
  ├── cadastro.php     # Tela de registro de clientes
  ├── logout.php       # Encerramento de sessão
  └── database.sql     # Script para criação do banco de dados
```

## 📋 Como Rodar o Projeto Localmente (XAMPP)

1. **Preparar os Arquivos:**
   - Baixe o projeto e extraia a pasta `projeto` dentro do diretório `htdocs` do seu XAMPP (geralmente em `C:\xampp\htdocs`).

2. **Configurar o Banco de Dados:**
   - Abra o **XAMPP Control Panel** e inicie o **Apache** e o **MySQL**.
   - Acesse o [phpMyAdmin](http://localhost/phpmyadmin) no seu navegador.
   - Clique em "Novo" e crie um banco de dados chamado `destino_certo`.
   - Clique na aba "Importar", selecione o arquivo `database.sql` que está na raiz do projeto e clique em "Executar".

3. **Configurar a Conexão (se necessário):**
   - Se você alterou a senha padrão do MySQL no seu XAMPP, edite o arquivo `projeto/sistema/conexao.php` e altere a variável `$pass`.

4. **Acessar o Sistema:**
   - Abra o navegador e acesse: `http://localhost/projeto`

## 🔐 Dados de Acesso Padrão

### Administrador:
- **E-mail:** `admin@destinocerto.com`
- **Senha:** `admin123`

### Cliente de Exemplo:
- Você pode criar um novo cliente na tela de **Cadastro** ou usar o script SQL para inserir um manualmente.

---
Desenvolvido como projeto escolar para a agência **Destino Certo Turismo**.
