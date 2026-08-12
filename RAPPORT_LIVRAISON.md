# Rapport de livraison — G-Courrier v1.0

## Périmètre livré

La version livrée fournit une application intranet PHP/MySQL pour le Secrétariat général. Elle comprend l’authentification, le tableau de bord, les registres entrants et sortants, l’affectation des entrants, les notifications, la recherche multicritère, l’archivage, les utilisateurs, les services, les rapports, les paramètres et le journal d’activité.

| Domaine | État |
|---|---|
| Authentification et sessions | Implémenté |
| Gestion entrants | Implémenté |
| Gestion sortants | Implémenté |
| Affectations et historique | Implémenté |
| Recherche avancée | Implémenté |
| Notifications | Implémenté |
| Archives et restauration | Implémenté, restauration administrateur |
| Utilisateurs et rôles | Implémenté |
| Services | Implémenté |
| Paramètres et numérotation | Implémenté |
| Rapports imprimables | Implémenté |
| Journal d’activité | Implémenté |
| Responsive design | Implémenté |
| Dépendances externes | Aucune |

## Contrôles réalisés

La syntaxe PHP de la configuration, des gabarits, des modules entrants, des modules sortants, des archives, de la recherche, des notifications, des paramètres, des rapports, des utilisateurs et des journaux a été validée avec PHP 8.3 CLI. Une recherche statique a confirmé l’absence de références aux anciennes colonnes `parametres(cle,valeur)` et `ip_address` incompatibles avec le schéma final.

Le schéma `sql/database.sql` comprend les tables de rôles, permissions, utilisateurs, services, courriers, affectations, pièces jointes, archives, historiques, journal, notifications, paramètres et séquences. Les préfixes de numérotation `CE` et `CS` sont configurables.

## Points d’installation à vérifier sur le serveur cible

Le test d’intégration complet doit être exécuté sur la machine XAMPP de l’administration, car il nécessite Apache, MySQL, une base initialisée et les droits d’écriture sur les répertoires de téléversement. Après import du SQL, l’équipe doit vérifier la connexion PDO, la création effective de `uploads/courriers` et `uploads/avatars`, l’accès depuis un second poste du réseau local et la restauration d’une sauvegarde.

## Limites connues de la version 1.0

L’export PDF s’appuie sur la fonction d’impression du navigateur afin de rester totalement hors ligne et sans dépendance externe. La numérisation est représentée par le téléversement d’un fichier déjà numérisé ; l’intégration directe avec un scanner dépend du poste Windows ou Linux et n’est pas standardisée par PHP. Le suivi de réception des affectations peut être enrichi dans une version ultérieure avec un écran dédié de confirmation par le service destinataire.
