# Gestão de Usuários (PHP + MySQL)

Aplicação CRUD simples para gerenciar usuários com PHP puro e MySQL.

## Requisitos
- PHP 8+ com extensão PDO MySQL
- MySQL 5.7+ ou MariaDB
- Servidor web simples (Apache, Nginx ou PHP built-in)

## Instalação
1. Clone ou copie os arquivos para seu servidor.
2. Crie o banco e a tabela:
   ```sql
   CREATE DATABASE gestaousuarios CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
   USE gestaousuarios;

   CREATE TABLE users (
       id INT AUTO_INCREMENT PRIMARY KEY,
       name VARCHAR(100) NOT NULL,
       email VARCHAR(150) NOT NULL,
       phone VARCHAR(30) NOT NULL,
       created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
   );
   ```
3. Ajuste as credenciais do banco em `config/db.php` (host, nome do banco, usuário e senha).

## Rodando com servidor embutido do PHP
No diretório do projeto:
```bash
php -S localhost:8000
```
Acesse em `http://localhost:8000`.

## Páginas
- `index.php` — lista usuários, com links para editar e excluir.
- `create.php` — formulário de cadastro.
- `edit.php` — formulário de edição.
- `delete.php` — recebe POST para excluir.

## Observações
- Usa prepared statements (PDO).
- Mensagens simples de sucesso/erro via query string.
- Validações básicas no backend (campos obrigatórios e e-mail válido).


