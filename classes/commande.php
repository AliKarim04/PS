<?php
class Commande {
    private PDO $db;

    public function __construct(PDO $db){
        $this->db = $db;
    }

    // ===============================
    // 🔹 Commander avec template
    // ===============================
    public function commanderAvecTemplate($mesure, $quantite, $idCompte, $idTemplate, $idStatus){
        
        $sql = "INSERT INTO Commande (mesure, quantite, idCompte, idTemplate, idstatues)
                VALUES (?, ?, ?, ?, ?)";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([$mesure, $quantite, $idCompte, $idTemplate, $idStatus]);

        return $this->db->lastInsertId();
    }

    // ===============================
    // 🔹 Commander avec personnalisation
    // ===============================
    public function commanderPersonnalise($mesure, $quantite, $idCompte, $idStatus, $detail, $logo){

        // 1. créer commande
        $sql = "INSERT INTO Commande (mesure, quantite, idCompte, idstatues)
                VALUES (?, ?, ?, ?)";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([$mesure, $quantite, $idCompte, $idStatus]);

        $idCommande = $this->db->lastInsertId();

        // 2. créer patch personnalisé
        $patch = new PatchPersonaliser($this->db);
        $patch->create($detail, $logo, $idCommande);

        return $idCommande;
    }
}