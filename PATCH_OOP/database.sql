-- ============================================================
--  PATCHIFY — Full Database Schema
--  Database: PS
--  Import via phpMyAdmin or mysql CLI
-- ============================================================

CREATE DATABASE IF NOT EXISTS PS CHARACTER SET utf8 COLLATE utf8_general_ci;
USE PS;

-- ── Accounts ──
CREATE TABLE IF NOT EXISTS CompteClient (
    idCompte        INT PRIMARY KEY AUTO_INCREMENT,
    nom             VARCHAR(100) NOT NULL,
    telephone       VARCHAR(20),
    email           VARCHAR(100),
    motDePasse      VARCHAR(255),
    dateInscription DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ── Order statuses ──
CREATE TABLE IF NOT EXISTS statusCmd (
    idstatues INT PRIMARY KEY AUTO_INCREMENT,
    libelle   VARCHAR(50) NOT NULL
) ENGINE=InnoDB;

INSERT IGNORE INTO statusCmd (idstatues, libelle) VALUES
(1, 'en_attente'),
(2, 'acceptee'),
(3, 'refusee'),
(4, 'terminee');

-- ── Patch templates ──
CREATE TABLE IF NOT EXISTS TemplatePatch (
    idTemplate       INT PRIMARY KEY AUTO_INCREMENT,
    nom              VARCHAR(100) NOT NULL,
    prix             DECIMAL(10,2) NOT NULL,
    imagePatch       VARCHAR(255),
    descriptionPatch TEXT
) ENGINE=InnoDB;

-- Sample templates
INSERT INTO TemplatePatch (nom, prix, imagePatch, descriptionPatch) VALUES
('Ecusson Classique',  45.00, NULL, 'Patch brodé classique avec finitions dorées'),
('Badge Moderne',      55.00, NULL, 'Design épuré et contemporain'),
('Blason Royal',       75.00, NULL, 'Broderie détaillée style héraldique'),
('Logo Minimaliste',   35.00, NULL, 'Patch sobre et élégant'),
('Vintage Heritage',   65.00, NULL, 'Style rétro avec bordure tressée'),
('Motif Géométrique',  50.00, NULL, 'Formes géométriques brodées');

-- ── Orders ──
CREATE TABLE IF NOT EXISTS Commande (
    idCommande    INT PRIMARY KEY AUTO_INCREMENT,
    idCompte      INT,
    quantite      INT DEFAULT 1,
    mesure        VARCHAR(50),
    Datecommande  DATETIME DEFAULT CURRENT_TIMESTAMP,
    idTemplate    INT NULL,
    idstatues     INT DEFAULT 1,
    FOREIGN KEY (idCompte)   REFERENCES CompteClient(idCompte),
    FOREIGN KEY (idTemplate) REFERENCES TemplatePatch(idTemplate),
    FOREIGN KEY (idstatues)  REFERENCES statusCmd(idstatues)
) ENGINE=InnoDB;

-- ── Custom patches ──
CREATE TABLE IF NOT EXISTS PatchPersonaliser (
    idPatchPerso  INT PRIMARY KEY AUTO_INCREMENT,
    detail        TEXT,
    logo          VARCHAR(255),
    prixcalculer  DECIMAL(10,2) DEFAULT 0,
    idCommande    INT,
    FOREIGN KEY (idCommande) REFERENCES Commande(idCommande)
) ENGINE=InnoDB;

-- ── Production tracking (used by Qt admin) ──
CREATE TABLE IF NOT EXISTS ProduitRealise (
    idProduit          INT PRIMARY KEY AUTO_INCREMENT,
    quantiteRealisee   INT,
    dateRealisation    DATE,
    idCommande         INT,
    FOREIGN KEY (idCommande) REFERENCES Commande(idCommande)
) ENGINE=InnoDB;
