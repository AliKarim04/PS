<?php
class SeConnecter {
    private PDO $conn;
    private string $servername = "localhost";
    private string $username   = "root";
    private string $password   = "";
    private string $dbname     = "PS";

    public function __construct() {
        session_start();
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
            header("Location: connexion.html");
            exit();
        }

        $username = trim($_POST['username'] ?? '');
        $password = $_POST['password'] ?? '';

        if ($username === '' || $password === '') {
            $this->fail('empty');
        }

        $hashedPassword = md5($password);
        $stmt = $this->conn->prepare("SELECT idCompte, nom FROM CompteClient WHERE nom = ? AND motDePasse = ? LIMIT 1");
        $stmt->execute([$username, $hashedPassword]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$user) {
            $this->fail('bad_login');
        }

        $_SESSION['id_client'] = (int)$user['idCompte'];
        $_SESSION['nom_client'] = $user['nom'];
        header("Location: menu.html");
        exit();
    }
}

$seConnecter = new SeConnecter();
$seConnecter->handle();
?>
