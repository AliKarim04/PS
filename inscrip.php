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

if (isset($_POST['nom'], $_POST['telephone'], $_POST['email'], $_POST['password'], $_POST['confirm_password'])) {

    $nom              = $_POST['nom'];
    $telephone        = $_POST['telephone'];
    $email            = $_POST['email'];
    $Password         = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    if (!empty($nom) && !empty($telephone) && !empty($email) && !empty($Password)) {

        if ($Password === $confirm_password) {

            $hashedPassword = md5($Password);

            $sql = "INSERT INTO CompteClient (nom, telephone, email, motDePasse)
                    VALUES ('$nom', '$telephone', '$email', '$hashedPassword')";

            $conn->exec($sql);

            header("Location: connexion.html");
            exit();

        } else {
            echo "Les mots de passe ne correspondent pas.";
        }

    } else {
        echo "Remplir tous les champs.";
    }

} else {
    echo "Formulaire non soumis.";
}
?>