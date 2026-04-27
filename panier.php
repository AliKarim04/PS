<?php
$host = 'localhost';
$dbname = 'PS';
$user = 'root';
$pass = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Erreur DB : " . $e->getMessage());
}
session_start();

//on cree un panier si vide
if (!isset($_SESSION['panier'])) {
    $_SESSION['panier'] = [];
}

//les actions post du html
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    //supprimer un article
    if (isset($_POST['supprimer'])) {
        $index = intval($_POST['indice']);
        if (isset($_SESSION['panier'][$index])) {
            unset($_SESSION['panier'][$index]);
            $_SESSION['panier'] = array_values($_SESSION['panier']); // Réindexe 0,1,2...
        }
    }
    
    // AJOUTER un article (depuis catalogue ou personnalisation)
  if ($action === 'ajouter') {
        $_SESSION['panier'][] = [
            'type'   => $_POST['type'] ?? 'template',
            'id'     => $_POST['id'] ?? null,
            'nom'    => $_POST['nom'] ?? 'Patch',
            'prix'   => floatval($_POST['prix'] ?? 0),
            'qte'    => intval($_POST['qte'] ?? 1),
            'mesure' => $_POST['mesure'] ?? '10x10cm',
            'detail' => $_POST['detail'] ?? ''
        ];
    }
    
    // validation de la cmd insertion dans la base
      if ($action === 'valider' && !empty($_SESSION['panier'])) {
        $id_client = $_SESSION['id_client'] ?? 1; // a remplacer par auth
        
        foreach ($_SESSION['panier'] as $article) {
            // Insertion dans Commande
            $sql = "INSERT INTO Commande (idCompte, quantite, mesure, Datecommande, idTemplate, idstatues) 
                    VALUES (?, ?, ?, NOW(), ?, 1)";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                $id_client,
                $article['qte'],
                $article['mesure'],
                $article['type'] === 'template' ? $article['id'] : null
            ]);
            
            $id_cmd = $pdo->lastInsertId();
            
            // Si patch personnalisé → insertion dans PatchPersonaliser
            if ($article['type'] === 'personnalise' && !empty($article['detail'])) {
                $sql_perso = "INSERT INTO PatchPersonaliser (detail, logo, prixcalculer, idCommande) 
                              VALUES (?, NULL, ?, ?)";
                $stmt_perso = $pdo->prepare($sql_perso);
                $stmt_perso->execute([$article['detail'], $article['prix'], $id_cmd]);
            }
        }
        
        // vide du panier apres validation 
        $_SESSION['panier'] = [];
    }
}

// 5. Redirection vers ton HTML
header("Location: panier.html");
exit;
?>