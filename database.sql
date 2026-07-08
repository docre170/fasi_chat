-- ============================================================
-- FasiChat Classroom — Schéma de la base de données
-- ============================================================
-- Modèle relationnel pour la plateforme de messagerie académique.
-- Moteur InnoDB pour l'intégrité référentielle.
-- Encodage utf8mb4 pour le support Unicode complet.
-- ============================================================

CREATE DATABASE IF NOT EXISTS fasichat_classroom
    DEFAULT CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE fasichat_classroom;

-- ------------------------------------------------------------
-- Suppression des tables existantes (ordre inverse des FK)
-- ------------------------------------------------------------
DROP TABLE IF EXISTS vues_valve;
DROP TABLE IF EXISTS convocation_destinataires;
DROP TABLE IF EXISTS convocations;
DROP TABLE IF EXISTS fichiers;
DROP TABLE IF EXISTS messages;
DROP TABLE IF EXISTS mur_pedagogique_posts;
DROP TABLE IF EXISTS annonces_valve;
DROP TABLE IF EXISTS cours_enseignants;
DROP TABLE IF EXISTS utilisateurs;
DROP TABLE IF EXISTS cours;
DROP TABLE IF EXISTS promotions;

-- ------------------------------------------------------------
-- 1. Promotions
-- ------------------------------------------------------------
CREATE TABLE promotions (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    nom         VARCHAR(100) NOT NULL,
    annee       VARCHAR(20)  NOT NULL,
    INDEX idx_promotions_annee (annee)
) ENGINE=InnoDB;

-- ------------------------------------------------------------
-- 2. Cours
-- ------------------------------------------------------------
CREATE TABLE cours (
    id            INT AUTO_INCREMENT PRIMARY KEY,
    nom           VARCHAR(150) NOT NULL,
    code          VARCHAR(20)  NOT NULL UNIQUE,
    description   TEXT,
    promotion_id  INT          NOT NULL,
    INDEX idx_cours_promotion (promotion_id),
    CONSTRAINT fk_cours_promotion FOREIGN KEY (promotion_id) REFERENCES promotions(id)
        ON DELETE CASCADE
) ENGINE=InnoDB;

-- ------------------------------------------------------------
-- 3. Utilisateurs
-- ------------------------------------------------------------
CREATE TABLE utilisateurs (
    id            INT AUTO_INCREMENT PRIMARY KEY,
    nom_complet   VARCHAR(150) NOT NULL,
    email         VARCHAR(100) NOT NULL UNIQUE,
    matricule     VARCHAR(20)  NOT NULL UNIQUE,
    mot_de_passe  VARCHAR(255) NOT NULL,
    role          ENUM('etudiant','enseignant','assistant','doyen','vicedoyen','apparitaire') NOT NULL,
    promotion_id  INT          DEFAULT NULL,
    est_en_ligne  TINYINT(1)   DEFAULT 0,
    date_creation TIMESTAMP    DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_utilisateurs_role (role),
    INDEX idx_utilisateurs_promotion (promotion_id),
    CONSTRAINT fk_utilisateurs_promotion FOREIGN KEY (promotion_id) REFERENCES promotions(id)
        ON DELETE SET NULL
) ENGINE=InnoDB;

-- ------------------------------------------------------------
-- 4. Cours — Enseignants (relation N:N)
-- ------------------------------------------------------------
CREATE TABLE cours_enseignants (
    cours_id       INT NOT NULL,
    utilisateur_id INT NOT NULL,
    PRIMARY KEY (cours_id, utilisateur_id),
    CONSTRAINT fk_ce_cours       FOREIGN KEY (cours_id)       REFERENCES cours(id)
        ON DELETE CASCADE,
    CONSTRAINT fk_ce_utilisateur FOREIGN KEY (utilisateur_id) REFERENCES utilisateurs(id)
        ON DELETE CASCADE
) ENGINE=InnoDB;

-- ------------------------------------------------------------
-- 5. Messages (privés, publics, mur)
-- ------------------------------------------------------------
CREATE TABLE messages (
    id              INT AUTO_INCREMENT PRIMARY KEY,
    expediteur_id   INT       NOT NULL,
    destinataire_id INT       DEFAULT NULL,
    cours_id        INT       DEFAULT NULL,
    contenu         TEXT      NOT NULL,
    type_message    ENUM('prive','public','mur') DEFAULT 'public',
    date_envoi      TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    lu              TINYINT(1) DEFAULT 0,
    INDEX idx_messages_expediteur (expediteur_id),
    INDEX idx_messages_destinataire (destinataire_id),
    INDEX idx_messages_cours (cours_id),
    INDEX idx_messages_type (type_message),
    CONSTRAINT fk_messages_expediteur   FOREIGN KEY (expediteur_id)   REFERENCES utilisateurs(id)
        ON DELETE CASCADE,
    CONSTRAINT fk_messages_destinataire FOREIGN KEY (destinataire_id) REFERENCES utilisateurs(id)
        ON DELETE SET NULL,
    CONSTRAINT fk_messages_cours        FOREIGN KEY (cours_id)        REFERENCES cours(id)
        ON DELETE CASCADE
) ENGINE=InnoDB;

-- ------------------------------------------------------------
-- 6. Fichiers (documents, images, vidéos, audio)
-- ------------------------------------------------------------
CREATE TABLE fichiers (
    id              INT AUTO_INCREMENT PRIMARY KEY,
    message_id      INT       DEFAULT NULL,
    expediteur_id   INT       NOT NULL,
    nom_original    VARCHAR(255) NOT NULL,
    nom_stocke      VARCHAR(255) NOT NULL,
    type_fichier    VARCHAR(50)  NOT NULL,
    taille          INT          NOT NULL,
    type_mime       VARCHAR(100) NOT NULL,
    date_upload     TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_fichiers_message (message_id),
    INDEX idx_fichiers_expediteur (expediteur_id),
    CONSTRAINT fk_fichiers_message    FOREIGN KEY (message_id)    REFERENCES messages(id)
        ON DELETE CASCADE,
    CONSTRAINT fk_fichiers_expediteur FOREIGN KEY (expediteur_id) REFERENCES utilisateurs(id)
        ON DELETE CASCADE
) ENGINE=InnoDB;

-- ------------------------------------------------------------
-- 7. Convocations (émissibles par Doyen / Vice-Doyen)
-- ------------------------------------------------------------
CREATE TABLE convocations (
    id              INT AUTO_INCREMENT PRIMARY KEY,
    expediteur_id   INT       NOT NULL,
    objet           VARCHAR(255) NOT NULL,
    date_reunion    DATE      NOT NULL,
    heure_reunion   TIME      NOT NULL,
    lieu            VARCHAR(255) NOT NULL,
    message         TEXT,
    date_envoi      TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_convocations_expediteur (expediteur_id),
    CONSTRAINT fk_convocations_expediteur FOREIGN KEY (expediteur_id) REFERENCES utilisateurs(id)
        ON DELETE CASCADE
) ENGINE=InnoDB;

-- ------------------------------------------------------------
-- 8. Destinataires des convocations
-- ------------------------------------------------------------
CREATE TABLE convocation_destinataires (
    convocation_id  INT       NOT NULL,
    utilisateur_id  INT       NOT NULL,
    lu              TINYINT(1) DEFAULT 0,
    PRIMARY KEY (convocation_id, utilisateur_id),
    INDEX idx_cd_utilisateur (utilisateur_id),
    CONSTRAINT fk_cd_convocation  FOREIGN KEY (convocation_id)  REFERENCES convocations(id)
        ON DELETE CASCADE,
    CONSTRAINT fk_cd_utilisateur  FOREIGN KEY (utilisateur_id)  REFERENCES utilisateurs(id)
        ON DELETE CASCADE
) ENGINE=InnoDB;

-- ------------------------------------------------------------
-- 9. Annonces Valve (tableau d'affichage institutionnel)
-- ------------------------------------------------------------
CREATE TABLE annonces_valve (
    id                INT AUTO_INCREMENT PRIMARY KEY,
    apparitaire_id    INT       NOT NULL,
    titre             VARCHAR(255) NOT NULL,
    contenu           TEXT      NOT NULL,
    categorie         ENUM('urgent','convocation','information','academique') DEFAULT 'information',
    date_publication  TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    date_expiration   DATE      DEFAULT NULL,
    fichier_joint     VARCHAR(255) DEFAULT NULL,
    INDEX idx_annonces_categorie (categorie),
    INDEX idx_annonces_date (date_publication),
    INDEX idx_annonces_apparitaire (apparitaire_id),
    CONSTRAINT fk_annonces_apparitaire FOREIGN KEY (apparitaire_id) REFERENCES utilisateurs(id)
        ON DELETE CASCADE
) ENGINE=InnoDB;

-- ------------------------------------------------------------
-- 10. Mur pédagogique (posts enseignants / assistants)
-- ------------------------------------------------------------
CREATE TABLE mur_pedagogique_posts (
    id                INT AUTO_INCREMENT PRIMARY KEY,
    auteur_id         INT       NOT NULL,
    cours_id          INT       NOT NULL,
    contenu           TEXT      NOT NULL,
    fichier_joint     VARCHAR(255) DEFAULT NULL,
    date_publication  TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_mur_auteur (auteur_id),
    INDEX idx_mur_cours (cours_id),
    CONSTRAINT fk_mur_auteur FOREIGN KEY (auteur_id) REFERENCES utilisateurs(id)
        ON DELETE CASCADE,
    CONSTRAINT fk_mur_cours  FOREIGN KEY (cours_id)  REFERENCES cours(id)
        ON DELETE CASCADE
) ENGINE=InnoDB;

-- ------------------------------------------------------------
-- 11. Vues Valve (traçage des consultations)
-- ------------------------------------------------------------
CREATE TABLE vues_valve (
    annonce_id    INT       NOT NULL,
    utilisateur_id INT      NOT NULL,
    date_vue      TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (annonce_id, utilisateur_id),
    INDEX idx_vues_utilisateur (utilisateur_id),
    CONSTRAINT fk_vues_annonce    FOREIGN KEY (annonce_id)    REFERENCES annonces_valve(id)
        ON DELETE CASCADE,
    CONSTRAINT fk_vues_utilisateur FOREIGN KEY (utilisateur_id) REFERENCES utilisateurs(id)
        ON DELETE CASCADE
) ENGINE=InnoDB;

-- ============================================================
-- DONNÉES DE DÉMONSTRATION
-- ============================================================

-- Promotions
INSERT INTO promotions (nom, annee) VALUES
    ('L2 FASI',              '2025-2026'),
    ('L3 Cybersécurité',    '2025-2026'),
    ('M1 Informatique',     '2025-2026');

-- Cours
INSERT INTO cours (nom, code, description, promotion_id) VALUES
    ('Programmation Web PHP',   'PHP-POO-L2', 'Cours de Programmation Orientée Objet en PHP', 1),
    ('Cybersécurité avancée',   'CYBER-L3',   'Sécurité des systèmes et réseaux',             2),
    ('Systèmes Embarqués',      'SEM-L3',     'Programmation des systèmes embarqués',          2);

-- Utilisateurs (mot de passe: password123 — hash bcrypt)
INSERT INTO utilisateurs (nom_complet, email, matricule, mot_de_passe, role, promotion_id) VALUES
    ('Pr. KUTANGILA',    'doyen@faculte.edu',        'ADMIN001', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'doyen',       NULL),
    ('Pr. MANPUYA',      'vdoyen@faculte.edu',       'ADMIN002', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'vicedoyen',   NULL),
    ('DJ. ROLLY',        'apparitaire@faculte.edu',  'ADMIN003', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'apparitaire', NULL),
    ('Prof. KABEYA',     'mbaye@faculte.edu',        'ENS001',   '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'enseignant',  NULL),
    ('Ass. BAHATI',      'assistant@faculte.edu',    'ASS001',   '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'assistant',   NULL),
    ('Samiel Banzolele', 'samiel@etudiant.edu',      'ET2024001','$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'etudiant',    1),
    ('Divine Katende',   'divine@etudiant.edu',      'ET2024002','$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'etudiant',    1),
    ('Dan BAKENDA',      'dan@etudiant.edu',         'ET2024003','$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'etudiant',    1),
    ('Beloved MAZUA',    'beloved@etudiant.edu',     'ET2024004','$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'etudiant',    1),
    ('YVE SHONGO',       'yve@etudiant.edu',         'ET2024005','$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'etudiant',    1);

-- Associations cours ↔ enseignants
INSERT INTO cours_enseignants (cours_id, utilisateur_id) VALUES
    (1, 4),  -- Prof. KABEYA → Programmation Web PHP
    (1, 5),  -- Ass. BAHATI  → Programmation Web PHP
    (2, 4),  -- Prof. KABEYA → Cybersécurité avancée
    (3, 4);  -- Prof. KABEYA → Systèmes Embarqués
