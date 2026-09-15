<?php
class Inscrip {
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
            header("Location: auth-message.html?type=register&code=server");
            exit();
        }
    }

    private function fail(string $code): void {
        header("Location: auth-message.html?type=register&code=" . urlencode($code));
        exit();
    }

    public function handle(): void {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header("Location: inscription.html");
            exit();
        }

        $nom              = trim($_POST['nom'] ?? '');
        $telephone        = trim($_POST['telephone'] ?? '');
        $email            = trim($_POST['email'] ?? '');
        $password         = $_POST['password'] ?? '';
        $confirm_password = $_POST['confirm_password'] ?? '';

        if ($nom === '' || $telephone === '' || $email === '' || $password === '' || $confirm_password === '') {
            $this->fail('empty');
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $this->fail('invalid_email');
        }

        if ($password !== $confirm_password) {
            $this->fail('password_mismatch');
        }

        $check = $this->conn->prepare("SELECT idCompte FROM CompteClient WHERE email = ? LIMIT 1");
        $check->execute([$email]);
        if ($check->fetch()) {
            $this->fail('email_exists');
        }

        $hashedPassword = md5($password);
        $stmt = $this->conn->prepare("INSERT INTO CompteClient (nom, telephone, email, motDePasse) VALUES (?, ?, ?, ?)");
        $stmt->execute([$nom, $telephone, $email, $hashedPassword]);

        header("Location: connexion.html?registered=1");
        exit();
    }
}

$inscrip = new Inscrip();
$inscrip->handle();
?>
