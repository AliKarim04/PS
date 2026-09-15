<?php
class Panier {
    private PDO $pdo;
    private string $host   = 'localhost';
    private string $dbname = 'PS';
    private string $user   = 'root';
    private string $pass   = '';

    public function __construct() {
        session_start();
        try {
            $this->pdo = new PDO("mysql:host={$this->host};dbname={$this->dbname};charset=utf8", $this->user, $this->pass);
            $this->pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch (PDOException $e) {
            header("Location: auth-message.html?type=cart&code=server");
            exit();
        }
        if (!isset($_SESSION['panier'])) {
            $_SESSION['panier'] = [];
        }
    }

    private function redirectCart(): void {
        header("Location: panier.html");
        exit();
    }

    private function fail(string $code): void {
        header("Location: auth-message.html?type=cart&code=" . urlencode($code));
        exit();
    }

    private function saveLogo(): string {
        if (!isset($_FILES['logo']) || $_FILES['logo']['error'] === UPLOAD_ERR_NO_FILE) {
            return '';
        }
        if ($_FILES['logo']['error'] !== UPLOAD_ERR_OK) {
            $this->fail('bad_request');
        }
        if ($_FILES['logo']['size'] > 10 * 1024 * 1024) {
            $this->fail('bad_request');
        }
        $allowed = ['png', 'svg', 'pdf'];
        $ext = strtolower(pathinfo($_FILES['logo']['name'], PATHINFO_EXTENSION));
        if (!in_array($ext, $allowed, true)) {
            $this->fail('bad_request');
        }
        $dir = __DIR__ . '/uploads';
        if (!is_dir($dir)) {
            mkdir($dir, 0777, true);
        }
        $safeName = 'logo_' . date('Ymd_His') . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
        $target = $dir . '/' . $safeName;
        if (!move_uploaded_file($_FILES['logo']['tmp_name'], $target)) {
            $this->fail('server');
        }
        return 'uploads/' . $safeName;
    }

    public function handle(): void {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirectCart();
        }

        $action = $_POST['action'] ?? '';

        if (isset($_POST['supprimer'])) {
            $index = intval($_POST['indice'] ?? -1);
            if (isset($_SESSION['panier'][$index])) {
                unset($_SESSION['panier'][$index]);
                $_SESSION['panier'] = array_values($_SESSION['panier']);
            }
            $this->redirectCart();
        }

        if ($action === 'ajouter') {
            $type = $_POST['type'] ?? 'template';
            $qte = max(1, intval($_POST['qte'] ?? 1));
            $mesure = trim($_POST['mesure'] ?? '10x10cm');
            $nom = trim($_POST['nom'] ?? 'Patch');
            $prix = max(0, floatval($_POST['prix'] ?? 0));
            $id = isset($_POST['id']) && $_POST['id'] !== '' ? intval($_POST['id']) : null;
            $detail = trim($_POST['detail'] ?? '');
            $logo = '';

            if ($type === 'template') {
                if (!$id || $nom === '' || $prix <= 0) {
                    $this->fail('bad_request');
                }
            } elseif ($type === 'personnalise') {
                if ($nom === '' || $detail === '' || $mesure === '') {
                    $this->fail('empty');
                }
                $logo = $this->saveLogo();
            } else {
                $this->fail('bad_request');
            }

            $_SESSION['panier'][] = [
                'type'   => $type,
                'id'     => $id,
                'nom'    => $nom,
                'prix'   => $prix,
                'qte'    => $qte,
                'mesure' => $mesure,
                'detail' => $detail,
                'logo'   => $logo
            ];
            $this->redirectCart();
        }

        if ($action === 'valider') {
            if (empty($_SESSION['panier'])) {
                $this->fail('bad_request');
            }
            if (!isset($_SESSION['id_client'])) {
                $this->fail('login_required');
            }

            $id_client = (int)$_SESSION['id_client'];
            $this->pdo->beginTransaction();
            try {
                foreach ($_SESSION['panier'] as $article) {
                    $stmt = $this->pdo->prepare(
                        "INSERT INTO Commande (idCompte, quantite, mesure, Datecommande, idTemplate, idstatues) VALUES (?, ?, ?, NOW(), ?, 1)"
                    );
                    $stmt->execute([
                        $id_client,
                        max(1, intval($article['qte'] ?? 1)),
                        $article['mesure'] ?? '10x10cm',
                        ($article['type'] ?? '') === 'template' ? ($article['id'] ?? null) : null
                    ]);

                    $id_cmd = (int)$this->pdo->lastInsertId();

                    if (($article['type'] ?? '') === 'personnalise') {
                        $stmtPerso = $this->pdo->prepare(
                            "INSERT INTO PatchPersonaliser (detail, logo, prixcalculer, idCommande) VALUES (?, ?, ?, ?)"
                        );
                        $stmtPerso->execute([
                            $article['detail'] ?? '',
                            $article['logo'] ?? '',
                            floatval($article['prix'] ?? 0),
                            $id_cmd
                        ]);
                    }
                }
                $this->pdo->commit();
                $_SESSION['panier'] = [];
                header("Location: commandes.php");
                exit();
            } catch (Exception $e) {
                $this->pdo->rollBack();
                $this->fail('server');
            }
        }

        $this->fail('bad_request');
    }
}

$panier = new Panier();
$panier->handle();
?>
