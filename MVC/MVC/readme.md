# Sistema de Gerenciamento de Produtos MVC
**SENAI Félix Guisard**

Sistema completo de gerenciamento de produtos com arquitetura MVC desenvolvido em PHP.

## 🚀 Tecnologias Utilizadas

- PHP 7.4+
- MySQL
- PDO (PHP Data Objects)
- HTML5
- CSS3

## 📋 Funcionalidades

- ✅ Listar produtos
- ✅ Adicionar novo produto
- ✅ Editar produto
- ✅ Excluir produto
- ✅ Busca e filtros
- ✅ Design responsivo

## 🔧 Instalação

### 1. Criar o Banco de Dados

Execute o seguinte SQL no phpMyAdmin:
```sql
CREATE DATABASE produtos_db CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;

USE produtos_db;

CREATE TABLE produtos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(255) NOT NULL,
    preco DECIMAL(10, 2) NOT NULL,
    categoria VARCHAR(100) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Inserir produtos de exemplo
INSERT INTO produtos (nome, preco, categoria) VALUES
('Chuteira Nike Mercurial', 899.90, 'Calçados'),
('Bola de Futsal Penalty', 189.90, 'Bolas'),
('Camisa Kings League', 249.90, 'Uniformes'),
('Luvas de Goleiro Adidas', 159.90, 'Acessórios'),
('Meião de Futebol', 29.90, 'Uniformes'),
('Caneleira Nike', 79.90, 'Acessórios');
```

### 2. Configurar a Conexão

Edite o arquivo `config/database.php` com suas credenciais:
```php
private $host = "localhost";
private $db_name = "produtos_db";
private $username = "root";  // seu usuário
private $password = "";      // sua senha
```

### 3. Executar o Projeto

- Coloque a pasta `projeto_mvc` dentro de `htdocs` (XAMPP) ou `www` (WAMP)
- Acesse: `http://localhost/projeto_mvc/`

## 📁 Estrutura MVC

- **Model (Produto.php)**: Lógica de negócios e acesso ao banco
- **View (views/)**: Interface do usuário
- **Controller (ProdutoController.php)**: Intermediário entre Model e View

## 🎨 Tema

Produtos relacionados ao futsal, futebol e Kings League Brasil.

## 👨‍💻 Desenvolvido por

SENAI Félix Guisard - Exercício Prático MVC

---

© 2024 - Todos os direitos reservados