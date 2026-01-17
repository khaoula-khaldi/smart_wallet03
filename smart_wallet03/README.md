# Smart Wallet – MVC PHP

## Description
Application de gestion des revenus et dépenses développée en PHP natif
en utilisant l’architecture MVC sans framework.

## Architecture
- MVC (Model – View – Controller)
- Front Controller (public/index.php)
- Routing via .htaccess

## Technologies
- PHP 8+
- PostgreSQL
- PDO
- HTML / CSS

## Installation
1. Cloner le projet
2. Configurer la base de données dans `config/config.php`
3. Importer `database/database.sql`
4. Lancer le projet via `public/`

## Routes principales
- /login
- /register
- /dashboard
- /income
- /expense
- /category

## Sécurité
- Requêtes préparées (PDO)
- Protection XSS basique
- Sessions PHP
