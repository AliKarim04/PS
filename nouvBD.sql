-- =============================================
-- BASE DE DONNÉES : PATCH BRODERIE
-- =============================================
CREATE DATABASE IF NOT EXISTS patch_broderie;
USE patch_broderie;

-- =============================================
-- 1. COMPTE CLIENT (optionnel)
-- =============================================
CREATE TABLE CompteClient (
    idCompte        INT PRIMARY KEY AUTO_INCREMENT,
    nom             VARCHAR(100) NOT NULL,
    telephone       VARCHAR(20),
    email           VARCHAR(100) NOT NULL UNIQUE,
    motDePasse      VARCHAR(255) NOT NULL,
    dateInscription DATETIME DEFAULT NOW()
);

-- =============================================
-- 2. TEMPLATE (géré par Java, lu par PHP/C++)
-- =============================================
CREATE TABLE Template (
    idTemplate      INT PRIMARY KEY AUTO_INCREMENT,
    nom             VARCHAR(100) NOT NULL,
    prix            DECIMAL(10,2) NOT NULL,
    patchImage      VARCHAR(255),
    description     VARCHAR(500),
    estDisponible   BOOLEAN DEFAULT TRUE
);

-- =============================================
-- 3. PATCH PERSONNALISÉ (créé par client PHP)
-- =============================================
CREATE TABLE PatchPersonaliser (
    idPatchPerso    INT PRIMARY KEY AUTO_INCREMENT,
    detail          VARCHAR(500),
    logo            VARCHAR(255),
    dateCreation    DATETIME DEFAULT NOW()
);

-- =============================================
-- 4. COMMANDE (PHP insère, C++ met à jour)
-- =============================================
CREATE TABLE Commande (
    idCommande      INT PRIMARY KEY AUTO_INCREMENT,
    mesure          VARCHAR(100),
    quantite        INT NOT NULL,
    statut          ENUM(
                        'en_attente',
                        'en_cours',
                        'terminee',
                        'annulee'
                    ) DEFAULT 'en_attente',
    dateCommande    DATETIME DEFAULT NOW(),
    dateLivraison   DATETIME DEFAULT NULL,
    prixTotale      DECIMAL(10,2) DEFAULT NULL,

    -- Client connecté OU invité
    idCompte        INT DEFAULT NULL,
    nomInvite       VARCHAR(100) DEFAULT NULL,
    telInvite       VARCHAR(20) DEFAULT NULL,

    -- Type de commande : template OU patch perso
    idTemplate      INT DEFAULT NULL,
    idPatchPerso    INT DEFAULT NULL,

    FOREIGN KEY (idCompte)
        REFERENCES CompteClient(idCompte)
        ON DELETE SET NULL,
    FOREIGN KEY (idTemplate)
        REFERENCES Template(idTemplate)
        ON DELETE SET NULL,
    FOREIGN KEY (idPatchPerso)
        REFERENCES PatchPersonaliser(idPatchPerso)
        ON DELETE SET NULL
);

-- =============================================
-- 5. CALCUL PRIX (géré entièrement par C++)
-- =============================================
CREATE TABLE CalculPrix (
    idCalculPrix          INT PRIMARY KEY AUTO_INCREMENT,
    machineSpeed          DECIMAL(10,2),
    timePerColorChange    DECIMAL(10,2),
    hourlyCost            DECIMAL(10,2),
    consumablesPerPatch   DECIMAL(10,2),
    markup                DECIMAL(10,2),
    stitches              INT,
    colors                INT,
    quantite              INT,
    -- Résultats calculés par C++
    timePerPatch          DECIMAL(10,2),
    patchPerHour          DECIMAL(10,2),
    costPerPatch          DECIMAL(10,2),
    pricePerPatch         DECIMAL(10,2),
    prixFinal             DECIMAL(10,2),
    dateCalcul            DATETIME DEFAULT NOW(),

    idPatchPerso          INT NOT NULL,
    FOREIGN KEY (idPatchPerso)
        REFERENCES PatchPersonaliser(idPatchPerso)
        ON DELETE CASCADE
);

-- =============================================
-- 6. PRODUIT RÉALISÉ (géré par C++ Admin)
-- =============================================
CREATE TABLE ProduitRealise (
    idProduit           INT PRIMARY KEY AUTO_INCREMENT,
    idCommande          INT NOT NULL,
    quantiteRealisee    INT DEFAULT 0,
    dateRealisation     DATETIME DEFAULT NOW(),
    note                VARCHAR(500),

    FOREIGN KEY (idCommande)
        REFERENCES Commande(idCommande)
        ON DELETE CASCADE
);

-- =============================================
-- 7. NOTIFICATION CHATBOT (géré par C++)
-- =============================================
CREATE TABLE Notification (
    idNotification  INT PRIMARY KEY AUTO_INCREMENT,
    idCommande      INT NOT NULL,
    message         VARCHAR(500),
    plateforme      VARCHAR(50),
    statut          ENUM(
                        'en_attente',
                        'envoyee',
                        'echouee'
                    ) DEFAULT 'en_attente',
    dateEnvoi       DATETIME DEFAULT NOW(),

    FOREIGN KEY (idCommande)
        REFERENCES Commande(idCommande)
        ON DELETE CASCADE
);

-- =============================================
-- VÉRIFICATION
-- =============================================
SHOW TABLES;