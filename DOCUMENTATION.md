# Documentation Technique - Gestion de Courrier Administratif

## 1. Présentation
Cette application est une solution Intranet locale développée en PHP 8 / MySQL pour la gestion du cycle de vie des courriers administratifs (Entrants et Sortants).

## 2. Prérequis
- Serveur local **XAMPP** (ou WAMP/Laragon) avec :
  - Apache 2.4+
  - PHP 8.0+
  - MySQL 5.7+ / MariaDB 10.4+

## 3. Installation
1. Copiez le dossier `gestion-courrier` dans le répertoire `htdocs` de votre installation XAMPP.
2. Démarrez Apache et MySQL depuis le panneau de contrôle XAMPP.
3. Ouvrez votre navigateur et allez sur `http://localhost/phpmyadmin`.
4. Créez une base de données nommée `gestion_courrier`.
5. Importez le fichier `sql/database.sql` situé dans le dossier du projet.
6. Vérifiez la configuration dans `config/database.php` (par défaut : root / sans mot de passe).

## 4. Accès par défaut
- **URL** : `http://localhost/gestion-courrier`
- **Email** : `admin@local.com`
- **Mot de passe** : `admin123`

## 5. Architecture du Projet
- `assets/` : Fichiers statiques (CSS, JS, Images, Uploads).
- `config/` : Configuration système, base de données et authentification.
- `includes/` : Composants d'interface réutilisables (Header, Footer, Sidebar).
- `pages/` : Modules fonctionnels de l'application.
- `sql/` : Script de création de la base de données.

## 6. Sécurité
- Mots de passe hashés avec l'algorithme BCRYPT (via `password_hash`).
- Protection contre les injections SQL grâce à l'utilisation de requêtes préparées PDO.
- Protection XSS par l'échappement des sorties (`htmlspecialchars`).
- Gestion des accès basée sur les rôles (RBAC).
- Journalisation complète des actions critiques dans la table `journal_actions`.
