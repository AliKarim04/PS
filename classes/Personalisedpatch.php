<?php
class PatchPersonaliser {
    private PDO $db;

    public function __construct(PDO $db){
        $this->db = $db;
    }

    public function create($detail, $logo, $idCommande){
        $sql = "INSERT INTO PatchPersonaliser (detail, logo, idCommande)
                VALUES (?, ?, ?)";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([$detail, $logo, $idCommande]);
    }
}