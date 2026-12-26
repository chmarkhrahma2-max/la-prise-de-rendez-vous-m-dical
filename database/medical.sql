CREATE DATABASE IF NOT EXISTS medical CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE medical;

CREATE TABLE utilisateurs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(120) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    telephone VARCHAR(30) DEFAULT NULL,
    mot_de_passe VARCHAR(255) NOT NULL,
    role ENUM('patient', 'admin') NOT NULL DEFAULT 'patient',
    date_creation TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE medecins (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(120) NOT NULL,
    specialite VARCHAR(100) NOT NULL,
    ville VARCHAR(100) NOT NULL,
    prix DECIMAL(8,2) NOT NULL,
    description TEXT,
    actif TINYINT(1) NOT NULL DEFAULT 1
);

CREATE TABLE rendez_vous (
    id INT AUTO_INCREMENT PRIMARY KEY,
    patient_id INT NOT NULL,
    medecin_id INT NOT NULL,
    date_rdv DATE NOT NULL,
    heure_rdv TIME NOT NULL,
    motif TEXT,
    statut ENUM('confirme', 'annule', 'termine') NOT NULL DEFAULT 'confirme',
    date_creation TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (patient_id) REFERENCES utilisateurs(id) ON DELETE CASCADE,
    FOREIGN KEY (medecin_id) REFERENCES medecins(id) ON DELETE RESTRICT,
    INDEX idx_disponibilite (medecin_id, date_rdv, heure_rdv, statut)
);

-- Compte administrateur de démonstration.
-- Mot de passe : Admin123!
INSERT INTO utilisateurs (nom, email, telephone, mot_de_passe, role)
VALUES ('Administrateur', 'admin@medirendezvous.ma', NULL,
'$2y$12$/QNpURZo.gFMWLViiXR/yuCFcjGcnL9X0CSoqGbFW7P12H0XBaW7G', 'admin');

INSERT INTO medecins (nom, specialite, ville, prix, description) VALUES
('Dr. Salma Benali', 'Médecine générale', 'Casablanca', 200, 'Consultations générales et suivi de santé.'),
('Dr. Youssef Amrani', 'Cardiologie', 'Casablanca', 350, 'Prévention et suivi des maladies cardiovasculaires.'),
('Dr. Lina El Mansouri', 'Dermatologie', 'Berrechid', 300, 'Soins de la peau et consultation dermatologique.'),
('Dr. Mehdi Alaoui', 'Pédiatrie', 'Casablanca', 250, 'Accompagnement médical des enfants.'),
('Dr. Nadia Berrada', 'Gynécologie', 'Settat', 300, 'Consultation et suivi gynécologique.');

-- Compte administrateur supplémentaire.
-- Email : admin@gmail.com | Mot de passe : Admin123!
INSERT INTO utilisateurs (nom, email, telephone, mot_de_passe, role)
VALUES ('Admin', 'admin@gmail.com', NULL,
'$2y$12$uUbUMYFoMJTeDL9R/LCOyulOTSU.Yy5iuVo3HTR.U2OJikzliH6Um', 'admin');
