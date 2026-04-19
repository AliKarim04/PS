-- =============================================
-- 1. COMPTE CLIENT (optionnel)
-- =============================================
CREATE TABLE CompteClient (
    idCompte        INT PRIMARY KEY AUTO_INCREMENT,
    nom             VARCHAR(100) NOT NULL,
    telephone       VARCHAR(20),
    email           VARCHAR(100) NOT NULL UNIQUE,
    motDePasse      VARCHAR(255) NOT NULL,  -- stocké en hash bcrypt
    dateInscription DATETIME DEFAULT NOW()
);

-- =============================================
-- 2. TEMPLATE (géré par Java, lu par PHP/C++)
-- =============================================
CREATE TABLE Template (
    idTemplate      INT PRIMARY KEY AUTO_INCREMENT,
    nom             VARCHAR(100),
    prix            DECIMAL(10,2),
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
    prixTotale      DECIMAL(10,2) DEFAULT NULL,  -- calculé par C++

    -- Client connecté OU invité (l'un des deux)
    idCompte        INT DEFAULT NULL,
    nomInvite       VARCHAR(100) DEFAULT NULL,
    telInvite       VARCHAR(20)  DEFAULT NULL,

    -- Type de commande (l'un des deux)
    idTemplate      INT DEFAULT NULL,
    idPatchPerso    INT DEFAULT NULL,

    FOREIGN KEY (idCompte)    REFERENCES CompteClient(idCompte),
    FOREIGN KEY (idTemplate)  REFERENCES Template(idTemplate),
    FOREIGN KEY (idPatchPerso) REFERENCES PatchPersonaliser(idPatchPerso),

    -- Contrainte : invité OU connecté
    CONSTRAINT chk_client CHECK (
        (idCompte IS NOT NULL AND nomInvite IS NULL)
        OR
        (idCompte IS NULL AND nomInvite IS NOT NULL)
    ),
    -- Contrainte : template OU perso
    CONSTRAINT chk_type CHECK (
        (idTemplate IS NOT NULL AND idPatchPerso IS NULL)
        OR
        (idTemplate IS NULL AND idPatchPerso IS NOT NULL)
    )
);

-- =============================================
-- 5. CALCUL PRIX (géré par C++)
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

    idPatchPerso          INT,
    FOREIGN KEY (idPatchPerso) REFERENCES PatchPersonaliser(idPatchPerso)
);

-- =============================================
-- 6. PRODUIT RÉALISÉ (géré par C++ Admin)
-- =============================================
CREATE TABLE ProduitRealise (
    idProduit       INT PRIMARY KEY AUTO_INCREMENT,
    idCommande      INT NOT NULL,
    quantiteRealisee INT DEFAULT 0,
    dateRealisation  DATETIME DEFAULT NOW(),
    note            VARCHAR(500),

    FOREIGN KEY (idCommande) REFERENCES Commande(idCommande)
);

-- =============================================
-- 7. NOTIFICATION CHATBOT (géré par C++)
-- =============================================
CREATE TABLE Notification (
    idNotification  INT PRIMARY KEY AUTO_INCREMENT,
    idCommande      INT NOT NULL,
    message         VARCHAR(500),
    plateforme      VARCHAR(50),   -- 'whatsapp', 'facebook', etc.
    statut          ENUM('envoyee', 'echouee', 'en_attente') DEFAULT 'en_attente',
    dateEnvoi       DATETIME DEFAULT NOW(),

    FOREIGN KEY (idCommande) REFERENCES Commande(idCommande)
);