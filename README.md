# G-Courrier — Application de gestion de courrier administratif

## Présentation

G-Courrier est une application web intranet destinée à la gestion du cycle de vie des courriers administratifs entrants et sortants. Elle est conçue pour fonctionner sur un serveur local XAMPP avec PHP 8, MySQL, Apache, HTML5, CSS3 et JavaScript natif. Aucun service Internet ni aucune API externe ne sont nécessaires à son fonctionnement.

L’interface adopte une identité institutionnelle bleue, jaune et rouge, inspirée de la charte graphique du Gouvernement de la République démocratique du Congo fournie dans les ressources du projet. Le fonctionnement est responsive et couvre les usages desktop, tablette et mobile sur le réseau local.

## Installation sous XAMPP

Copiez le dossier `gestion-courrier` dans le répertoire `htdocs` de XAMPP, par exemple `C:\xampp\htdocs\gestion-courrier`. Démarrez ensuite **Apache** et **MySQL** depuis le panneau de contrôle XAMPP. Ouvrez phpMyAdmin, créez ou importez la base avec le fichier `sql/database.sql`, puis ajustez au besoin les constantes de connexion dans `config/database.php`.

L’application est accessible à l’adresse `http://localhost/gestion-courrier/`. Sur un autre poste du réseau local, utilisez l’adresse IP du serveur XAMPP, par exemple `http://192.168.1.10/gestion-courrier/`.

## Compte initial

| Élément | Valeur initiale |
|---|---|
| E-mail | `admin@local.com` |
| Mot de passe | `admin123` |
| Rôle | Administrateur |

Le mot de passe initial doit être remplacé dès la première connexion. En production locale, il est recommandé d’utiliser un compte nominatif par agent plutôt qu’un compte partagé.

## Modules disponibles

| Module | Fonctionnalités principales |
|---|---|
| Authentification | Connexion, déconnexion, sessions sécurisées, CSRF, journal de connexion |
| Tableau de bord | KPI, urgences, courriers récents, répartition des statuts, actions rapides |
| Courriers entrants | Création, modification, recherche, pièce jointe, affectation, archivage, historique |
| Courriers sortants | Création, modification, validation, envoi, archivage, impression, historique |
| Recherche avancée | Recherche par numéro, objet, tiers, référence, type, statut et période |
| Notifications | Alertes d’affectation et suivi de lecture |
| Archives | Consultation annuelle ou mensuelle, restauration par l’administrateur |
| Utilisateurs | Comptes, rôles, services, activation et désactivation |
| Services | Référentiel des services actifs et inactifs |
| Rapports | Flux mensuels, activité par service, indicateurs annuels, impression |
| Paramètres | Identité de la direction, coordonnées, logo, année et préfixes |
| Journal d’activité | Audit des créations, modifications, affectations, archivages et connexions |

## Rôles

L’**Administrateur** dispose de l’ensemble des droits, y compris la gestion des utilisateurs, services, paramètres, archives et journaux. L’**Agent Courrier** enregistre, numérise, modifie, affecte, recherche et archive les courriers selon les droits qui lui sont attribués. Le **Directeur** consulte, valide, affecte et exploite les statistiques. L’**Agent** ne consulte que les courriers qui lui sont affectés ou affectés à son service.

## Numérotation

Les numéros sont générés au format `CE-AAAA-000001` pour les entrants et `CS-AAAA-000001` pour les sortants. Les préfixes peuvent être configurés dans le module Paramètres. La génération recherche la dernière séquence de l’année concernée et incrémente le numéro suivant.

## Sécurité

Les mots de passe sont stockés avec `password_hash`, les requêtes métier utilisent PDO avec paramètres liés et les sorties HTML sont échappées avec `htmlspecialchars`. Les formulaires d’écriture possèdent un jeton CSRF. Les sessions activent les cookies HTTP-only, la régénération d’identifiant et les attributs de sécurité appropriés. Les documents téléversés sont limités par taille et type MIME, stockés avec un nom aléatoire et servis via un contrôleur authentifié. Le dossier `uploads` interdit l’exécution de scripts.

Sur le serveur local, il faut également restreindre l’accès au réseau administratif, protéger le compte Windows ou Linux hébergeant XAMPP, effectuer des sauvegardes régulières de la base MySQL et ne jamais exposer le port Apache directement à Internet.

## Sauvegarde et restauration

Depuis phpMyAdmin, sélectionnez la base `gestion_courrier`, choisissez **Exporter**, puis le format SQL. Pour restaurer une copie, choisissez **Importer** et exécutez le fichier SQL sauvegardé. Les documents du dossier `uploads` doivent être sauvegardés séparément avec le même niveau de protection que la base.

## Vérification technique

La syntaxe de l’ensemble des fichiers PHP a été contrôlée avec PHP 8.3 CLI. La cible applicative reste PHP 8.x sous XAMPP. Avant mise en production, réaliser un test fonctionnel complet avec une copie de la base et vérifier les droits d’écriture de `uploads/courriers` et `uploads/avatars`.
