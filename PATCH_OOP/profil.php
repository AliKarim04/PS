<?php
class Profil {
    private $conn;
    private string $servername = "localhost";
    private string $db_user    = "root";
    private string $db_pass    = "";
    private string $dbname     = "PS";

    private int $id;
    private string $msg     = '';
    private string $msgType = '';

    public function __construct() {
        // ── Session & Auth ───────────────────────────────────────────
        session_start();
        if (!isset($_SESSION['id_client'])) {
            header("Location: connexion.html");
            exit();
        }

        // ── DB Connection ────────────────────────────────────────────
        try {
            $this->conn = new PDO("mysql:host=$this->servername;dbname=$this->dbname;charset=utf8", $this->db_user, $this->db_pass);
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch(PDOException $e) {
            die("Connection failed: " . $e->getMessage());
        }

        $this->id = $_SESSION['id_client'];
    }

    public function handle(): void {
        // ── Handle POST actions ──────────────────────────────────────
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $action = $_POST['action'] ?? '';

            // Update profile info
            if ($action === 'update_info') {
                $nom       = $_POST['nom']       ?? '';
                $telephone = $_POST['telephone'] ?? '';
                $email     = $_POST['email']     ?? '';

                $id = $this->id;

                if (!empty($nom) && !empty($telephone) && !empty($email)) {
                    $check = $this->conn->query("SELECT idCompte FROM CompteClient WHERE email = '$email' AND idCompte != $id");
                    if ($check->fetch()) {
                        $this->msg     = "Cet email est déjà utilisé par un autre compte.";
                        $this->msgType = "error";
                    } else {
                        $this->conn->exec("UPDATE CompteClient SET nom = '$nom', telephone = '$telephone', email = '$email' WHERE idCompte = $id");
                        $this->msg     = "Profil mis à jour avec succès.";
                        $this->msgType = "success";
                    }
                } else {
                    $this->msg     = "Remplir tous les champs.";
                    $this->msgType = "error";
                }
            }

            // Update password
            if ($action === 'update_password') {
                $old_password     = $_POST['old_password']     ?? '';
                $new_password     = $_POST['new_password']     ?? '';
                $confirm_password = $_POST['confirm_password'] ?? '';

                $id = $this->id;

                if (!empty($old_password) && !empty($new_password) && !empty($confirm_password)) {
                    if ($new_password === $confirm_password) {
                        $hashed_old = md5($old_password);
                        $check = $this->conn->query("SELECT idCompte FROM CompteClient WHERE idCompte = $id AND motDePasse = '$hashed_old'");
                        if ($check->fetch()) {
                            $hashed_new = md5($new_password);
                            $this->conn->exec("UPDATE CompteClient SET motDePasse = '$hashed_new' WHERE idCompte = $id");
                            $this->msg     = "Mot de passe modifié avec succès.";
                            $this->msgType = "success";
                        } else {
                            $this->msg     = "Ancien mot de passe incorrect.";
                            $this->msgType = "error";
                        }
                    } else {
                        $this->msg     = "Les nouveaux mots de passe ne correspondent pas.";
                        $this->msgType = "error";
                    }
                } else {
                    $this->msg     = "Remplir tous les champs.";
                    $this->msgType = "error";
                }
            }

            // Logout
            if ($action === 'logout') {
                session_destroy();
                header("Location: connexion.html");
                exit();
            }
        }
    }

    public function render(): void {
        $id = $this->id;
        $msg = $this->msg;
        $msgType = $this->msgType;

        // ── Fetch user data ──────────────────────────────────────────
        $stmt = $this->conn->query("SELECT * FROM CompteClient WHERE idCompte = $id");
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$user) {
            session_destroy();
            header("Location: connexion.html");
            exit();
        }

        // ── Fetch order count ────────────────────────────────────────
        $stmtCmd        = $this->conn->query("SELECT COUNT(*) as total FROM Commande WHERE idCompte = $id");
        $cmdRow         = $stmtCmd->fetch(PDO::FETCH_ASSOC);
        $totalCommandes = $cmdRow['total'] ?? 0;

        // ── Build initials for avatar ────────────────────────────────
        $initials = strtoupper(substr($user['nom'], 0, 1));
        if (strpos($user['nom'], ' ') !== false) {
            $parts    = explode(' ', trim($user['nom']));
            $initials = strtoupper(substr($parts[0], 0, 1) . substr(end($parts), 0, 1));
        }

        // ── Load the HTML view ───────────────────────────────────────
        include 'profil.html';
    }
}

$profil = new Profil();
$profil->handle();
$profil->render();
?>
