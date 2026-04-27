<?php
// ── DB connection (PS database) ──────────────────────────────
$host   = 'localhost';
$dbname = 'PS';
$user   = 'root';
$pass   = '';
try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Erreur DB : " . $e->getMessage());
}

// ── Fetch templates ──────────────────────────────────────────
$templates = $pdo->query("SELECT * FROM TemplatePatch")->fetchAll(PDO::FETCH_ASSOC);

// ── Search filter ────────────────────────────────────────────
$search = trim($_GET['q'] ?? '');
if ($search !== '') {
    $templates = array_filter($templates, function($t) use ($search) {
        return stripos($t['nom'], $search) !== false;
    });
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>PATCH — Nos Templates</title>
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
      <a href="template.php" class="active">Template</a>
      <a href="personnaliser.html">Personnaliser</a>
      <a href="feedback.html">Feedback</a>
    </div>
    <div class="nav-right">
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

  <div class="page-wrap">

    <div class="section-head">
      <span class="eyebrow">Collection 2025</span>
      <h1 class="section-title">Nos Templates</h1>
    </div>

    <div class="search-wrap">
      <input
        class="search-input"
        type="text"
        id="search-input"
        placeholder="Rechercher un template..."
        value="<?= htmlspecialchars($search) ?>"
      >
    </div>

    <div class="template-grid" id="template-grid">
      <?php if (empty($templates)): ?>
        <p class="no-results">Aucun template trouvé.</p>
      <?php else: ?>
        <?php foreach ($templates as $t): ?>
          <div class="t-card" data-nom="<?= strtolower(htmlspecialchars($t['nom'])) ?>">

            <div class="t-card-img">
              <?php if (!empty($t['imagePatch'])): ?>
                <img src="<?= htmlspecialchars($t['imagePatch']) ?>" alt="<?= htmlspecialchars($t['nom']) ?>">
              <?php else: ?>
                <span class="t-card-img-placeholder"><?= htmlspecialchars($t['nom']) ?></span>
              <?php endif; ?>
            </div>

            <div class="t-card-info">
              <span class="t-card-name"><?= htmlspecialchars($t['nom']) ?></span>
              <span class="t-card-price"><?= number_format($t['prix'], 2, ',', ' ') ?> €</span>
            </div>

            <form action="panier.php" method="POST">
              <input type="hidden" name="action"  value="ajouter">
              <input type="hidden" name="type"    value="template">
              <input type="hidden" name="id"      value="<?= $t['idTemplate'] ?>">
              <input type="hidden" name="nom"     value="<?= htmlspecialchars($t['nom']) ?>">
              <input type="hidden" name="prix"    value="<?= $t['prix'] ?>">
              <input type="hidden" name="qte"     value="1">
              <input type="hidden" name="mesure"  value="10x10cm">
              <button type="submit" class="t-card-btn">Ajouter au panier</button>
            </form>

          </div>
        <?php endforeach; ?>
      <?php endif; ?>
    </div>

  </div>

  <script>
    // Live client-side search filter
    document.getElementById('search-input').addEventListener('input', function() {
      const q = this.value.toLowerCase();
      document.querySelectorAll('.t-card').forEach(card => {
        const nom = card.dataset.nom || '';
        card.style.display = nom.includes(q) ? '' : 'none';
      });
    });

    fetch('get_panier.php').then(r=>r.json()).then(d=>{
      document.getElementById('cart-count').textContent = d.length;
    }).catch(()=>{});
  </script>

</body>
</html>
