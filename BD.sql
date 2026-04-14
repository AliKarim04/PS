--table des comptes des clients
CREATE TABLE CompteClient (
    idCompte INT PRIMARY KEY AUTO_INCREMENT,
    email VARCHAR(50) NOT NULL UNIQUE,
    motDePasse VARCHAR(50)
);

-- table des commendes
CREATE TABLE commande(
    idCommande INT PRIMARY KEY AUTO_INCREMENT,
    messure VARCHAR(100),
    quantite INT NOT NULL,
    idCompte INT,
    FOREIGN KEY (idCompte)    REFERENCES CompteClient(idCompte)
);

-- table des patchs existe dans le site 
CREATE TABLE template (
    idTemplate INT PRIMARY KEY AUTO_INCREMENT,
    prix DECIMAL(10,2),
    patchImage VARCHAR(255),
    idCommande INT,
    FOREIGN KEY (idCommande)    REFERENCES commande(idCommande)
);

--  table des patch personaliser par l'utilisateur
CREATE TABLE patchPersonaliser(
    idpatchPersonaliser INT PRIMARY KEY AUTO_INCREMENT,
    detail VARCHAR(500),
    logo VARCHAR(255),
    idCommande INT,
    FOREIGN KEY (idCommande)   REFERENCES commande(idCommande)
);

-- table de calcul de prix

CREATE TABLE calculPrix(
    idCalculPrix INT PRIMARY KEY AUTO_INCREMENT,
    machineSpeed DECIMAL(10, 2),
    timePerColor DECIMAL(10, 2),
    hourlyCoste DECIMAL(10, 2),
    colors INT,
    quantite INT,
    consumables_per_patch   DECIMAL(10, 2),
    Stitches INT,
    idpatchPersonaliser INT,
    FOREIGN KEY (idpatchPersonaliser)  REFERENCES patchPersonaliser(idpatchPersonaliser)
);