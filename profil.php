<?php
// ── Session & Auth ───────────────────────────────────────────
session_start();
if (!isset($_SESSION['id_client'])) {
    header("Location: connexion.html");
    exit();
}

// ── DB Connection ────────────────────────────────────────────
$servername = "localhost";
$db_user    = "root";
$db_pass    = "";
$dbname     = "PS";

try {
    $conn = new PDO("mysql:host=$servername;dbname=$dbname;charset=utf8", $db_user, $db_pass);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}

$id      = $_SESSION['id_client'];
$msg     = '';
$msgType = '';

// ── Handle POST actions ──────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    // Update profile info
    if ($action === 'update_info') {
        $nom       = $_POST['nom']       ?? '';
        $telephone = $_POST['telephone'] ?? '';
        $email     = $_POST['email']     ?? '';

        if (!empty($nom) && !empty($telephone) && !empty($email)) {
            $check = $conn->query("SELECT idCompte FROM CompteClient WHERE email = '$email' AND idCompte != $id");
            if ($check->fetch()) {
                $msg     = "Cet email est déjà utilisé par un autre compte.";
                $msgType = "error";
            } else {
                $conn->exec("UPDATE CompteClient SET nom = '$nom', telephone = '$telephone', email = '$email' WHERE idCompte = $id");
                $msg     = "Profil mis à jour avec succès.";
                $msgType = "success";
            }
        } else {
            $msg     = "Remplir tous les champs.";
            $msgType = "error";
        }
    }

    // Update password
    if ($action === 'update_password') {
        $old_password     = $_POST['old_password']     ?? '';
        $new_password     = $_POST['new_password']     ?? '';
        $confirm_password = $_POST['confirm_password'] ?? '';

        if (!empty($old_password) && !empty($new_password) && !empty($confirm_password)) {
            if ($new_password === $confirm_password) {
                $hashed_old = md5($old_password);
                $check = $conn->query("SELECT idCompte FROM CompteClient WHERE idCompte = $id AND motDePasse = '$hashed_old'");
                if ($check->fetch()) {
                    $hashed_new = md5($new_password);
                    $conn->exec("UPDATE CompteClient SET motDePasse = '$hashed_new' WHERE idCompte = $id");
                    $msg     = "Mot de passe modifié avec succès.";
                    $msgType = "success";
                } else {
                    $msg     = "Ancien mot de passe incorrect.";
                    $msgType = "error";
                }
            } else {
                $msg     = "Les nouveaux mots de passe ne correspondent pas.";
                $msgType = "error";
            }
        } else {
            $msg     = "Remplir tous les champs.";
            $msgType = "error";
        }
    }

    // Logout
    if ($action === 'logout') {
        session_destroy();
        header("Location: connexion.html");
        exit();
    }
}

// ── Fetch user data ──────────────────────────────────────────
$stmt = $conn->query("SELECT * FROM CompteClient WHERE idCompte = $id");
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$user) {
    session_destroy();
    header("Location: connexion.html");
    exit();
}

// ── Fetch order count ────────────────────────────────────────
$stmtCmd        = $conn->query("SELECT COUNT(*) as total FROM Commande WHERE idCompte = $id");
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
?>
