-- ============================================================
--  SAHTEK - Base de données complète
--  Importer dans phpMyAdmin avant de lancer le projet
-- ============================================================

CREATE DATABASE IF NOT EXISTS sahtek CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE sahtek;

-- Table principale des utilisateurs (Admin + Médecin + Patient)
CREATE TABLE IF NOT EXISTS utilisateurs (
    id           INT AUTO_INCREMENT PRIMARY KEY,
    nom          VARCHAR(255) NOT NULL,
    email        VARCHAR(255) NOT NULL UNIQUE,
    mot_de_passe VARCHAR(255) NOT NULL,
    role         ENUM('ADMIN','MEDECIN','PATIENT') NOT NULL,
    telephone    VARCHAR(20)  DEFAULT NULL,
    specialite   VARCHAR(150) DEFAULT NULL,
    poste        VARCHAR(150) DEFAULT NULL,
    created_at   TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Disponibilités des médecins
CREATE TABLE IF NOT EXISTS disponibilites (
    id              INT AUTO_INCREMENT PRIMARY KEY,
    medecin_id      INT NOT NULL,
    date            DATE NOT NULL,
    heure_debut     TIME NOT NULL,
    heure_fin       TIME NOT NULL,
    max_rendez_vous INT NOT NULL DEFAULT 1,
    FOREIGN KEY (medecin_id) REFERENCES utilisateurs(id) ON DELETE CASCADE
);

-- Rendez-vous
CREATE TABLE IF NOT EXISTS rendez_vous (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    patient_id  INT NOT NULL,
    medecin_id  INT NOT NULL,
    date        DATE NOT NULL,
    heure_debut TIME NOT NULL,
    heure_fin   TIME NOT NULL,
    statut      ENUM('EN_ATTENTE','VALIDE','ANNULE','TERMINE') DEFAULT 'EN_ATTENTE',
    created_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (patient_id) REFERENCES utilisateurs(id) ON DELETE CASCADE,
    FOREIGN KEY (medecin_id) REFERENCES utilisateurs(id) ON DELETE CASCADE
);

-- Notifications
CREATE TABLE IF NOT EXISTS notifications (
    id             INT AUTO_INCREMENT PRIMARY KEY,
    utilisateur_id INT NOT NULL,
    message        TEXT NOT NULL,
    lu             TINYINT(1) DEFAULT 0,
    type           ENUM('DEMANDE_RENDEZ_VOUS','RENDEZ_VOUS_ACCEPTE','RENDEZ_VOUS_REFUSE') NOT NULL,
    created_at     TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (utilisateur_id) REFERENCES utilisateurs(id) ON DELETE CASCADE
);

-- ============================================================
--  Comptes de test  (mot de passe pour tous : Admin@1234)
-- ============================================================
INSERT INTO utilisateurs (nom, email, mot_de_passe, role) VALUES
('System Admin',    'admin@sahtek.tn',   '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'ADMIN'),
('Dr. Amira Trabelsi', 'dr.amira@sahtek.tn', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'MEDECIN'),
('Sami Mansour',    'sami@gmail.com',    '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'PATIENT');

UPDATE utilisateurs SET specialite='Cardiologie', poste='Chef de service', telephone='+216 71 234 567' WHERE role='MEDECIN';
UPDATE utilisateurs SET telephone='+216 55 123 456' WHERE role='PATIENT';
