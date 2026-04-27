<?php
$servername = "localhost";
$username   = "root";
$password   = "";
$dbname     = "PS";

try {
  $conn = new PDO("mysql:host=$servername;dbname=$dbname;charset=utf8", $username, $password);
  $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
  die("Connection failed: " . $e->getMessage());
}

session_start();

$username = $_POST['username'] ?? '';
$password = $_POST['password'] ?? '';

if (isset($_POST['username'], $_POST['password'])) {
    if(!empty($username) && !empty($password)) {
        $hashedPassword = md5($password);
        $sql  = "SELECT * FROM CompteClient WHERE nom = '$username' AND motDePasse = '$hashedPassword'";
        $stmt = $conn->query($sql);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($user) {
            $_SESSION['id_client'] = $user['idCompte'];
            header("Location: menu.html");
            exit();
        } else {
            echo "Nom d'utilisateur ou mot de passe incorrect.";
        }
    } else {
        echo "Remplir tous les champs.";
    }
}
?>