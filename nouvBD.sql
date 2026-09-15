-- Base se donnes de projrt de synthèse--
CREATE DATABASE PS;

USE PS;

-- Tbale: des comptes des clients
CREATE TABLE CompteClient (
    idCompte        INT            PRIMARY KEY AUTO_INCREMENT,
    nom             VARCHAR(100)   NOT NULL,
    telephone       VARCHAR(20)    NOT NULL,
    email           VARCHAR(100)   NOT NULL UNIQUE,
    motDePasse      VARCHAR(100)   NOT NULL,
    dateInscription DATE NOT NULL  DEFAULT (CURRENT_DATE)
);

-- Table :TemplatePatch
CREATE TABLE TemplatePatch (
    idTemplate           INT             PRIMARY KEY AUTO_INCREMENT,
    nom                  VARCHAR(100)    NOT NULL,
    prix                 DECIMAL(10, 2)  NOT NULL,
    imagePatch           VARCHAR(255),
    descriptionPatch     TEXT
);

-- Table :status
CREATE TABLE statusCmd (
    idstatues           INT             PRIMARY KEY AUTO_INCREMENT,
    libelle VARCHAR(50) DEFAULT 'en_attente'
);

-- Table : Commande
CREATE TABLE Commande (
    idCommande      INT             PRIMARY KEY AUTO_INCREMENT,
    mesure          VARCHAR(100),
    quantite        INT             NOT NULL DEFAULT 1,
    Datecommande    DATE            NOT NULL DEFAULT (CURRENT_DATE),
    dateLivraison   DATE,
    idCompte        INT,
    idTemplate      INT,
    idstatues        INT,
    CONSTRAINT fk_commande_compte
        FOREIGN KEY (idCompte)   REFERENCES CompteClient (idCompte),
    CONSTRAINT fk_commande_template
        FOREIGN KEY (idTemplate) REFERENCES TemplatePatch (idTemplate),
    CONSTRAINT fk_commande_statusCmd
        FOREIGN KEY (idstatues) REFERENCES statusCmd (idstatues)
);

-- Table : PatchPersonaliser
CREATE TABLE PatchPersonaliser (
    idPatchPerso    INT             PRIMARY KEY AUTO_INCREMENT,
    detail          TEXT,
    logo            VARCHAR(255),
    dateCreation    DATE            NOT NULL DEFAULT (CURRENT_DATE),
    prixcalculer    DECIMAL(10, 2),
    idCommande      INT             NOT NULL,
    CONSTRAINT fk_patch_commande
        FOREIGN KEY (idCommande) REFERENCES Commande (idCommande)
);

-- Table : ProduitRealise
CREATE TABLE ProduitRealise (
    idProduit           INT             PRIMARY KEY AUTO_INCREMENT,
    quantiteRealisee    INT             NOT NULL DEFAULT 0,
    dateRealisation     DATE,
    note                TEXT,
    idCommande          INT,
    CONSTRAINT fk_produit_commande
        FOREIGN KEY (idCommande) REFERENCES Commande (idCommande)
);

-- Table : Notification
CREATE TABLE Notification (
    idNotification  INT             PRIMARY KEY AUTO_INCREMENT,
    message_chat        TEXT            NOT NULL,
    statut          VARCHAR(50)     NOT NULL,
    dateEnvoi       DATETIME        NOT NULL DEFAULT CURRENT_TIMESTAMP,
    plateforme      VARCHAR(100),
    idCommande      INT,
    CONSTRAINT fk_notification_commande
        FOREIGN KEY (idCommande) REFERENCES Commande (idCommande)
);