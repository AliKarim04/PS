<?php
class ChangerMotDePasse {
    private PDO $conn;
    private string $servername = "localhost";
    private string $username   = "root";
    private string $password   = "";
    private string $dbname     = "PS";

    public function __construct() {
        try {
            $this->conn = new PDO("mysql:host={$this->servername};dbname={$this->dbname};charset=utf8", $this->username, $this->password);
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch(PDOException $e) {
            header("Location: auth-message.html?type=login&code=server");
            exit();
        }
    }

    private function fail(string $code): void {
        header("Location: auth-message.html?type=login&code=" . urlencode($code));
        exit();
    }

    public function handle(): void {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header("Location: changer-mdp.html");
            exit();
        }

        $username         = trim($_POST['username'] ?? '');
        $old_password     = $_POST['old_password'] ?? '';
        $new_password     = $_POST['new_password'] ?? '';
        $confirm_password = $_POST['confirm_password'] ?? '';

        if ($username === '' || $old_password === '' || $new_password === '' || $confirm_password === '') {
            $this->fail('empty');
        }

        if ($new_password !== $confirm_password) {
            $this->fail('password_mismatch');
        }

        $hashed_old = md5($old_password);
        $stmt = $this->conn->prepare("SELECT idCompte FROM CompteClient WHERE nom = ? AND motDePasse = ? LIMIT 1");
        $stmt->execute([$username, $hashed_old]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$user) {
            $this->fail('bad_login');
        }

        $hashed_new_password = md5($new_password);
        $update = $this->conn->prepare("UPDATE CompteClient SET motDePasse = ? WHERE idCompte = ?");
        $update->execute([$hashed_new_password, $user['idCompte']]);

        header("Location: connexion.html");
        exit();
    }
}

$changerMotDePasse = new ChangerMotDePasse();
$changerMotDePasse->handle();
?>
