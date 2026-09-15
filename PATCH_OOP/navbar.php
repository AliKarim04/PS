<?php
class Navbar {
    private string $activePage;

    public function __construct(string $activePage) {
        $this->activePage = $activePage;
    }

    public function render(): void {
        ?>
<nav class="navbar">
  <a href="menu.html" class="nav-logo">
    <div class="nav-logo-icon">
      <svg viewBox="0 0 16 16" fill="none" stroke="#c9a96e" stroke-width="1.3" width="15" height="15">
        <path d="M8 1C5.24 1 3 3.24 3 6c0 3.75 5 9 5 9s5-5.25 5-9c0-2.76-2.24-5-5-5z"/>
        <circle cx="8" cy="6" r="1.6" fill="#c9a96e" stroke="none"/>
      </svg>
    </div>
    <span class="nav-logo-name">Patch</span>
  </a>
  <div class="nav-links">
    <a href="menu.html"           <?= ($this->activePage==='menu')          ? 'class="active"' : '' ?>>Menu</a>
    <a href="template.php"        <?= ($this->activePage==='template')      ? 'class="active"' : '' ?>>Template</a>
    <a href="personnaliser.html"  <?= ($this->activePage==='personnaliser') ? 'class="active"' : '' ?>>Personnaliser</a>
  </div>
  <div class="nav-right">
      <a href="commandes.php" <?= ($this->activePage==='commandes') ? 'class="active"' : '' ?>>
        <svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.3" width="13" height="13">
          <rect x="2" y="3" width="12" height="11" rx="1"/><path d="M5 1v4M11 1v4M2 7h12"/>
        </svg>
        Commandes<span class="nav-notif-dot"></span>
      </a>
      <a href="profil.php" <?= ($this->activePage==='profil') ? 'class="active"' : '' ?>>
        <svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.3" width="13" height="13">
          <circle cx="8" cy="5" r="3"/><path d="M2 14c0-3.3 2.7-6 6-6s6 2.7 6 6"/>
        </svg>
        Profil
      </a>
      <a href="panier.html" <?= ($this->activePage==='panier') ? 'class="active"' : '' ?>>
        <svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.3" width="13" height="13">
          <path d="M1 1h2.5l2 8h7l2-6H4.5"/><circle cx="6.5" cy="13" r="1"/><circle cx="11" cy="13" r="1"/>
        </svg>
        Panier&nbsp;<span class="nav-badge" id="cart-count">0</span>
      </a>
    </div>
</nav>
<script>
  fetch('get_panier.php').then(r=>r.json()).then(d=>{
    document.getElementById('cart-count').textContent = d.length;
  }).catch(()=>{});
</script>
        <?php
    }
}

$navbar = new Navbar($activePage);
$navbar->render();
?>
