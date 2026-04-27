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

if (isset($_POST['username'], $_POST['old_password'], $_POST['new_password'], $_POST['confirm_password'])) {
    $username         = $_POST['username'];
    $old_password     = $_POST['old_password'];
    $new_password     = $_POST['new_password'];
    $confirm_password = $_POST['confirm_password'];

    if (!empty($username) && !empty($old_password) && !empty($new_password)) {
        if ($new_password === $confirm_password) {
            $hashed_old = md5($old_password);
            $sql  = "SELECT * FROM CompteClient WHERE nom = '$username' AND motDePasse = '$hashed_old'";
            $stmt = $conn->query($sql);
            $user = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($user) {
                $hashed_new_password = md5($new_password);
                $sql = "UPDATE CompteClient SET motDePasse = '$hashed_new_password' WHERE nom = '$username'";
                $conn->exec($sql);
                header("Location: connexion.html");
                exit();
            } else {
                echo "Nom d'utilisateur ou ancien mot de passe incorrect.";
            }
        } else {
            echo "Les nouveaux mots de passe ne correspondent pas.";
        }
    } else {
        echo "Remplir tous les champs.";
    }
}
?>