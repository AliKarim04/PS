<?php
session_start();

if (!isset($_SESSION['id_client'])) {
    header("Location: connexion.html");
    exit();
}

$host   = 'localhost';
$dbname = 'PS';
$user   = 'root';
$pass   = '';

$pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $user, $pass);
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

$idCompte = $_SESSION['id_client'];

$sql = "
    SELECT c.idCommande, c.quantite, c.mesure, c.Datecommande,
           t.nom AS nomPatch, t.prix,
           s.libelle AS statut
    FROM Commande c
    LEFT JOIN TemplatePatch t ON c.idTemplate = t.idTemplate
    LEFT JOIN statusCmd s     ON c.idstatues  = s.idstatues
    WHERE c.idCompte = ?
    ORDER BY c.Datecommande DESC
";

$stmt = $pdo->prepare($sql);
$stmt->execute([$idCompte]);
$commandes = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Count pending orders for notification
$pendingCount = 0;
foreach ($commandes as $cmd) {
    $s = mb_strtolower(trim($cmd['statut'] ?? ''));
    if ($s === 'en attente' || $s === 'en cours') $pendingCount++;
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>PATCH — Mes Commandes</title>
  <link rel="stylesheet" href="patch_style.css">
</head>
<body>

  <nav class="navbar">
    <a href="menu.html" class="nav-logo">
      <div class="nav-logo-icon">
        <svg viewBox="0 0 16 16" fill="none" stroke="#c9a96e" stroke-width="1.3" width="15" height="15">
          <path d="M8 1C5.24 1 3 3.24 3 6c0 3.75 5 9 5 9s5-5.25 5-9c0-2.76-2.24-5-5-5z"/>
          <circle cx="8" cy="6" r="1.6" fill="#c9a96e" stroke="none"/>
        </svg>
      </div>
      <span class="nav-logo-name">Patchify</span>
    </a>
    <div class="nav-links">
      <a href="menu.html">Menu</a>
      <a href="template.php">Template</a>
      <a href="personnaliser.html">Personnaliser</a>
      </div>
    <div class="nav-right">
      <a href="commandes.php" class="active">
        <svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.3" width="13" height="13">
          <rect x="2" y="3" width="12" height="11" rx="1"/><path d="M5 1v4M11 1v4M2 7h12"/>
        </svg>
        Commandes<?php if ($pendingCount > 0): ?><span class="nav-notif-dot"></span><?php endif; ?>
      </a>
      <a href="profil.php">
        <svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.3" width="13" height="13">
          <circle cx="8" cy="5" r="3"/><path d="M2 14c0-3.3 2.7-6 6-6s6 2.7 6 6"/>
        </svg>
        Profil
      </a>
      <a href="panier.html">
        <svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.3" width="13" height="13">
          <path d="M1 1h2.5l2 8h7l2-6H4.5"/><circle cx="6.5" cy="13" r="1"/><circle cx="11" cy="13" r="1"/>
        </svg>
        Panier&nbsp;<span class="nav-badge" id="cart-count">0</span>
      </a>
    </div>
  </nav>

  <div class="commandes-wrap">

    <div class="commandes-header">
      <div class="commandes-header-left">
        <span class="eyebrow">Suivi de commandes</span>
        <h1 class="section-title" style="text-align:left;margin-top:0.5rem;">Mes Commandes.</h1>
        <div class="commandes-count">
          <span class="commandes-count-num"><?= count($commandes) ?></span>
          commande<?= count($commandes) > 1 ? 's' : '' ?> au total
          <?php if ($pendingCount > 0): ?>
            &nbsp;&mdash;&nbsp; <strong style="color:var(--gold-dark);"><?= $pendingCount ?> en cours</strong>
          <?php endif; ?>
        </div>
      </div>
      <a href="template.php" class="btn-outline" style="padding:10px 24px;font-size:10px;">Voir les templates</a>
    </div>

    <?php if (empty($commandes)): ?>
      <div class="commandes-empty">
        <div class="commandes-empty-icon">&#9744;</div>
        <p>Vous n'avez aucune commande pour le moment.</p>
        <a href="template.php" class="btn-dark" style="padding:12px 28px;">Découvrir nos templates</a>
      </div>

    <?php else: ?>
      <div class="cmd-list">
        <?php foreach ($commandes as $cmd):
          $statusRaw = mb_strtolower(trim($cmd['statut'] ?? ''));
          $statusClass = 'status-default';
          if (strpos($statusRaw, 'attente') !== false)   $statusClass = 'status-en-attente';
          elseif (strpos($statusRaw, 'cours') !== false)  $statusClass = 'status-en-cours';
          elseif (strpos($statusRaw, 'termin') !== false) $statusClass = 'status-terminee';
          elseif (strpos($statusRaw, 'annul') !== false)  $statusClass = 'status-annulee';

          $total = ($cmd['prix'] ?? 0) * ($cmd['quantite'] ?? 1);
        ?>
          <div class="cmd-card">
            <div class="cmd-num">
              <span>N&deg;</span>
              <?= $cmd['idCommande'] ?>
            </div>
            <div class="cmd-details">
              <div class="cmd-patch-name"><?= htmlspecialchars($cmd['nomPatch'] ?? 'Patch personnalisé') ?></div>
              <div class="cmd-meta">
                <span>Qté: <?= $cmd['quantite'] ?></span>
                <span>Mesure: <?= htmlspecialchars($cmd['mesure']) ?></span>
                <span class="cmd-date"><?= date('d/m/Y', strtotime($cmd['Datecommande'])) ?></span>
              </div>
            </div>
            <div class="cmd-right">
              <div class="cmd-prix"><?= number_format($total, 2, ',', ' ') ?> MAD</div>
              <span class="cmd-status <?= $statusClass ?>"><?= htmlspecialchars($cmd['statut'] ?? 'Inconnu') ?></span>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>

  </div>

  <script>
    fetch('get_panier.php').then(r=>r.json()).then(d=>{
      document.getElementById('cart-count').textContent = d.length;
    }).catch(()=>{});
  </script>

</body>
</html>
