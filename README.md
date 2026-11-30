# Chirp: clone de rede social (estilo Twitter)

Aplicação web feita em **PHP 7 orientado a objetos**, padrão **MVC** (sem framework), **PDO** e **MySQL**.

## Funcionalidades

- Cadastro e login (senha com `password_hash`, sessão regenerada no login)
- Publicar e apagar tweets (até 280 caracteres)
- Seguir e deixar de seguir usuários
- Timeline com os tweets seus e de quem você segue, com paginação
- Perfil público com contadores de seguidores e seguindo
- Lista de pessoas para descobrir quem seguir

## Segurança

- Consultas com *prepared statements* (PDO), contra SQL Injection
- Saída escapada com `htmlspecialchars`, contra XSS
- Token CSRF em todos os formulários POST
- Só o dono pode apagar o próprio tweet

## Estrutura

```
public/          ponto de entrada (index.php) e assets
app/Core/        Router, Controller, Model e Database
app/Models/      User, Tweet, Follow
app/Controllers/ Auth, Tweet, User
app/Views/       templates PHP
config/          configuração do banco
database/        schema.sql
```

## Como rodar

Requisitos: PHP 7.3+ com as extensões `pdo_mysql` e `mbstring`, e MySQL/MariaDB.

1. Importe o banco: `mysql -u root -p < database/schema.sql`
2. Ajuste usuário e senha em `config/config.php`
3. Suba o servidor: `php -S localhost:8000 -t public`
4. Acesse http://localhost:8000

Em hospedagem Apache (cPanel), aponte o domínio para a pasta `public/` (o `.htaccess` já está incluso).

## Ideias para evoluir

- Curtidas e respostas
- Busca de usuários e hashtags
- Foto de perfil
- Testes automatizados
