-- Base de données pour la Gestion de Courrier Administratif
CREATE DATABASE IF NOT EXISTS gestion_courrier CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE gestion_courrier;

SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS notifications, historiques, archives, pieces_jointes, affectations, courriers_sortants, courriers_entrants, journal_actions, utilisateurs, role_permissions, permissions, roles, services, parametres, sequences;
SET FOREIGN_KEY_CHECKS = 1;

CREATE TABLE parametres (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nom_direction VARCHAR(255) NOT NULL,
    adresse VARCHAR(500), telephone VARCHAR(50), email_interne VARCHAR(150),
    annee_administrative YEAR NOT NULL, logo_path VARCHAR(255),
    prefixe_entrant VARCHAR(10) NOT NULL DEFAULT 'CE', prefixe_sortant VARCHAR(10) NOT NULL DEFAULT 'CS',
    numerotation_auto TINYINT(1) NOT NULL DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE services (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(150) NOT NULL UNIQUE, code VARCHAR(30) UNIQUE, description TEXT,
    statut ENUM('actif','inactif') NOT NULL DEFAULT 'actif',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE roles (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(80) NOT NULL UNIQUE, code VARCHAR(40) NOT NULL UNIQUE, description VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE permissions (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    code VARCHAR(80) NOT NULL UNIQUE, libelle VARCHAR(150) NOT NULL
) ENGINE=InnoDB;

CREATE TABLE role_permissions (
    role_id INT UNSIGNED NOT NULL, permission_id INT UNSIGNED NOT NULL,
    PRIMARY KEY (role_id, permission_id),
    CONSTRAINT fk_rp_role FOREIGN KEY (role_id) REFERENCES roles(id) ON DELETE CASCADE,
    CONSTRAINT fk_rp_permission FOREIGN KEY (permission_id) REFERENCES permissions(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE utilisateurs (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL, prenom VARCHAR(100) NOT NULL, email VARCHAR(150) NOT NULL UNIQUE,
    mot_de_passe VARCHAR(255) NOT NULL, role_id INT UNSIGNED NOT NULL, service_id INT UNSIGNED NULL,
    statut ENUM('actif','inactif') NOT NULL DEFAULT 'actif', avatar_path VARCHAR(255),
    dernier_login DATETIME NULL, created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT fk_user_role FOREIGN KEY (role_id) REFERENCES roles(id),
    CONSTRAINT fk_user_service FOREIGN KEY (service_id) REFERENCES services(id) ON DELETE SET NULL,
    INDEX idx_user_status (statut)
) ENGINE=InnoDB;

CREATE TABLE courriers_entrants (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    numero VARCHAR(50) NOT NULL UNIQUE, date_reception DATE NOT NULL, expediteur VARCHAR(255) NOT NULL,
    objet VARCHAR(500) NOT NULL, reference VARCHAR(150), service_concerne_id INT UNSIGNED NULL,
    urgence ENUM('normale','urgente','tres_urgente') NOT NULL DEFAULT 'normale', observation TEXT,
    document_path VARCHAR(255), statut ENUM('en_attente','en_cours','traite','archive') NOT NULL DEFAULT 'en_attente',
    enregistre_par INT UNSIGNED NOT NULL, created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP, archived_at DATETIME NULL,
    CONSTRAINT fk_in_service FOREIGN KEY (service_concerne_id) REFERENCES services(id) ON DELETE SET NULL,
    CONSTRAINT fk_in_user FOREIGN KEY (enregistre_par) REFERENCES utilisateurs(id),
    INDEX idx_in_date (date_reception), INDEX idx_in_status (statut), INDEX idx_in_urgent (urgence),
    FULLTEXT KEY ft_in_search (numero, expediteur, objet, reference)
) ENGINE=InnoDB;

CREATE TABLE courriers_sortants (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    numero VARCHAR(50) NOT NULL UNIQUE, date_envoi DATE NOT NULL, destinataire VARCHAR(255) NOT NULL,
    objet VARCHAR(500) NOT NULL, reference VARCHAR(150), service_expediteur_id INT UNSIGNED NOT NULL,
    responsable_id INT UNSIGNED NOT NULL, statut ENUM('brouillon','valide','envoye','archive') NOT NULL DEFAULT 'brouillon',
    observation TEXT, document_path VARCHAR(255), cree_par INT UNSIGNED NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP, updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    archived_at DATETIME NULL, CONSTRAINT fk_out_service FOREIGN KEY (service_expediteur_id) REFERENCES services(id),
    CONSTRAINT fk_out_manager FOREIGN KEY (responsable_id) REFERENCES utilisateurs(id),
    CONSTRAINT fk_out_user FOREIGN KEY (cree_par) REFERENCES utilisateurs(id),
    INDEX idx_out_date (date_envoi), INDEX idx_out_status (statut), FULLTEXT KEY ft_out_search (numero, destinataire, objet, reference)
) ENGINE=InnoDB;

CREATE TABLE affectations (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY, courrier_entrant_id INT UNSIGNED NOT NULL,
    service_id INT UNSIGNED NOT NULL, responsable_id INT UNSIGNED NULL,
    date_affectation DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP, date_reception DATETIME NULL,
    observation TEXT, statut ENUM('transmis','recu','en_traitement','termine') NOT NULL DEFAULT 'transmis',
    affecte_par INT UNSIGNED NOT NULL, CONSTRAINT fk_aff_in FOREIGN KEY (courrier_entrant_id) REFERENCES courriers_entrants(id) ON DELETE CASCADE,
    CONSTRAINT fk_aff_service FOREIGN KEY (service_id) REFERENCES services(id), CONSTRAINT fk_aff_responsable FOREIGN KEY (responsable_id) REFERENCES utilisateurs(id) ON DELETE SET NULL,
    CONSTRAINT fk_aff_user FOREIGN KEY (affecte_par) REFERENCES utilisateurs(id), INDEX idx_aff_mail (courrier_entrant_id), INDEX idx_aff_service (service_id)
) ENGINE=InnoDB;

CREATE TABLE pieces_jointes (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY, type_courrier ENUM('entrant','sortant') NOT NULL, courrier_id INT UNSIGNED NOT NULL,
    nom_fichier VARCHAR(255) NOT NULL, chemin_fichier VARCHAR(255) NOT NULL, taille INT UNSIGNED NULL, type_mime VARCHAR(100),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP, INDEX idx_attachment_mail (type_courrier, courrier_id)
) ENGINE=InnoDB;

CREATE TABLE archives (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY, type_courrier ENUM('entrant','sortant') NOT NULL, courrier_id INT UNSIGNED NOT NULL,
    numero VARCHAR(50) NOT NULL, date_archivage DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP, archive_par INT UNSIGNED NOT NULL,
    motif VARCHAR(255), restaure_le DATETIME NULL, restaure_par INT UNSIGNED NULL, INDEX idx_archive_date (date_archivage),
    CONSTRAINT fk_archive_user FOREIGN KEY (archive_par) REFERENCES utilisateurs(id), CONSTRAINT fk_restore_user FOREIGN KEY (restaure_par) REFERENCES utilisateurs(id) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE historiques (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY, type_courrier ENUM('entrant','sortant') NOT NULL, courrier_id INT UNSIGNED NOT NULL,
    action VARCHAR(100) NOT NULL, ancien_statut VARCHAR(40), nouveau_statut VARCHAR(40), utilisateur_id INT UNSIGNED NOT NULL,
    service_id INT UNSIGNED NULL, observation TEXT, created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_history_user FOREIGN KEY (utilisateur_id) REFERENCES utilisateurs(id), CONSTRAINT fk_history_service FOREIGN KEY (service_id) REFERENCES services(id) ON DELETE SET NULL,
    INDEX idx_history_mail (type_courrier, courrier_id), INDEX idx_history_date (created_at)
) ENGINE=InnoDB;

CREATE TABLE journal_actions (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY, utilisateur_id INT UNSIGNED NOT NULL, action VARCHAR(100) NOT NULL,
    module VARCHAR(100) NOT NULL, description TEXT, adresse_ip VARCHAR(45), user_agent VARCHAR(255), created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_log_user FOREIGN KEY (utilisateur_id) REFERENCES utilisateurs(id), INDEX idx_log_date (created_at), INDEX idx_log_module (module)
) ENGINE=InnoDB;

CREATE TABLE notifications (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY, utilisateur_id INT UNSIGNED NOT NULL, titre VARCHAR(150) NOT NULL,
    message TEXT NOT NULL, type VARCHAR(30) NOT NULL DEFAULT 'info', lien VARCHAR(255), lu TINYINT(1) NOT NULL DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP, CONSTRAINT fk_notification_user FOREIGN KEY (utilisateur_id) REFERENCES utilisateurs(id) ON DELETE CASCADE,
    INDEX idx_notification_user (utilisateur_id, lu)
) ENGINE=InnoDB;

CREATE TABLE sequences (
    prefix VARCHAR(2) NOT NULL, annee YEAR NOT NULL, dernier_numero INT UNSIGNED NOT NULL DEFAULT 0,
    PRIMARY KEY (prefix, annee)
) ENGINE=InnoDB;

INSERT INTO roles (nom, code, description) VALUES
('Administrateur','ADMIN','Administration complète de l’application'),
('Directeur','DIRECTEUR','Consultation, validation, affectation et statistiques'),
('Agent Courrier','COURRIER','Enregistrement, numérisation et affectation'),
('Agent','AGENT','Consultation et traitement des courriers affectés');

INSERT INTO permissions (code, libelle) VALUES
('courriers.lire','Consulter les courriers'), ('courriers.creer','Créer les courriers'), ('courriers.modifier','Modifier les courriers'),
('courriers.affecter','Affecter les courriers'), ('courriers.valider','Valider les courriers'), ('courriers.archiver','Archiver les courriers'),
('rapports.lire','Consulter les rapports'), ('administration.gerer','Gérer les paramètres et utilisateurs');

INSERT INTO services (nom, code, description) VALUES
('Direction Générale','DG','Service de la direction générale'), ('Service Courrier','SC','Bureau d’ordre et gestion du courrier'),
('Ressources Humaines','RH','Gestion des ressources humaines'), ('Comptabilité','COMPTA','Gestion financière');

INSERT INTO role_permissions (role_id, permission_id) SELECT r.id, p.id FROM roles r CROSS JOIN permissions p WHERE r.code = 'ADMIN';
INSERT INTO role_permissions (role_id, permission_id) SELECT r.id, p.id FROM roles r JOIN permissions p ON p.code IN ('courriers.lire','courriers.affecter','courriers.valider','courriers.archiver','rapports.lire') WHERE r.code = 'DIRECTEUR';
INSERT INTO role_permissions (role_id, permission_id) SELECT r.id, p.id FROM roles r JOIN permissions p ON p.code IN ('courriers.lire','courriers.creer','courriers.modifier','courriers.affecter','courriers.archiver','rapports.lire') WHERE r.code = 'COURRIER';
INSERT INTO role_permissions (role_id, permission_id) SELECT r.id, p.id FROM roles r JOIN permissions p ON p.code = 'courriers.lire' WHERE r.code = 'AGENT';

-- Mot de passe initial : admin123. Il est recommandé de le changer après la première connexion.
INSERT INTO utilisateurs (nom, prenom, email, mot_de_passe, role_id, service_id) VALUES
('Admin', 'Super', 'admin@local.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', (SELECT id FROM roles WHERE code='ADMIN'), (SELECT id FROM services WHERE code='DG'));
INSERT INTO parametres (nom_direction, adresse, annee_administrative, numerotation_auto) VALUES
('Ministère de l’Éducation Nationale et Nouvelle Citoyenneté – Secrétariat Général', 'Kinshasa, République Démocratique du Congo', YEAR(CURRENT_DATE), 1);
