<?php
require_once 'classes/Session.php';
require_once 'classes/Utilisateur.php';
require_once 'classes/ValveManagement.php';
Session::demarrer();

$utilisateur = Session::getUtilisateur();
$valve = new Valve();
$annonces = $valve->getToutesLesAnnonces();

$role = $utilisateur ? $utilisateur->getRole() : null;
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>FasiChat — Valve Faculté</title>
<link href="https://fonts.googleapis.com/css2?family=Sora:wght@300;400;500;600;700&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">
<link rel="stylesheet" href="assets/valve.css">
</head>
<body>
<div class="sidebar">
  <div class="sidebar-header">
    <div class="brand-mark">💬</div>
    <div class="brand-info"><h3>FasiChat</h3><span>Valve — Tableau d'affichage</span></div>
  </div>
  <div class="nav-tabs">
    <button class="nav-tab" onclick="location.href='<?= $utilisateur ? $utilisateur->getDashboardUrl() : 'index.php' ?>'">💬 Chat</button>
    <button class="nav-tab active">📣 Valve</button>
  </div>
  <div class="sidebar-cats">
    <div class="section-label">Catégories</div>
    <div class="cat-item active"><div class="cat-icon" style="background:rgba(79,163,224,0.15);">📋</div><div class="cat-info"><div class="cat-name">Toutes les annonces</div><div class="cat-count"><?= count($annonces) ?> publications</div></div></div>
    <div class="cat-item"><div class="cat-icon" style="background:rgba(239,68,68,0.12);">🚨</div><div class="cat-info"><div class="cat-name">Urgences</div><div class="cat-count"><?= count(array_filter($annonces, fn($a) => $a['categorie'] === 'urgent')) ?> publication</div></div></div>
    <div class="cat-item"><div class="cat-icon" style="background:rgba(245,158,11,0.12);">📅</div><div class="cat-info"><div class="cat-name">Convocations</div><div class="cat-count"><?= count(array_filter($annonces, fn($a) => $a['categorie'] === 'convocation')) ?> publication</div></div></div>
    <div class="cat-item"><div class="cat-icon" style="background:rgba(34,197,94,0.12);">📢</div><div class="cat-info"><div class="cat-name">Informations</div><div class="cat-count"><?= count(array_filter($annonces, fn($a) => $a['categorie'] === 'information')) ?> publication</div></div></div>
    <div class="cat-item"><div class="cat-icon" style="background:rgba(99,102,241,0.12);">🎓</div><div class="cat-info"><div class="cat-name">Académique</div><div class="cat-count"><?= count(array_filter($annonces, fn($a) => $a['categorie'] === 'academique')) ?> publication</div></div></div>
  </div>
  <div class="sidebar-profile">
    <div class="profile-avatar" style="background:linear-gradient(135deg,#6366f1,#4f46e5);"><div class="online-dot"></div>📣</div>
    <div class="profile-info"><h4><?= $utilisateur ? htmlspecialchars($utilisateur->getNomComplet()) : 'Visiteur' ?></h4><span style="color:#a5b4fc;font-size:10px;"><?= $role ? ucfirst($role) : 'Non connecté' ?></span></div>
    <?php if ($utilisateur): ?><a href="logout.php" class="icon-btn">🚪</a><?php endif; ?>
  </div>
</div>

<div class="main-area">
  <div class="valve-topbar">
    <div class="valve-topbar-icon">📣</div>
    <div class="valve-topbar-info"><h3>Valve — Faculté des Sciences</h3><p>Tableau d'affichage officiel</p></div>
    <div class="valve-topbar-actions">
      <?php if ($role === 'apparitaire'): ?>
      <button class="vt-btn primary" onclick="location.href='dashboard_apparitaire.php'">➕ Gérer le Valve</button>
      <?php endif; ?>
    </div>
  </div>

  <div class="valve-content">
    <div class="valve-hero">
      <div>
        <div class="hero-badge">TABLEAU D'AFFICHAGE OFFICIEL</div>
        <h2>Bienvenue sur le Valve 📣</h2>
        <p>Toutes les annonces officielles de la Faculté.</p>
      </div>
    </div>

    <div class="annonces-grid">
      <?php if (empty($annonces)): ?>
        <div style="grid-column:1/-1;text-align:center;padding:40px;color:var(--gray-400);">Aucune annonce pour le moment.</div>
      <?php endif; ?>

      <?php foreach ($annonces as $annonce): ?>
      <div class="annonce-card <?= $annonce['categorie'] === 'urgent' ? 'urgent' : ($annonce['categorie'] === 'convocation' ? 'convocation' : '') ?>" style="<?= $annonce['categorie'] === 'urgent' ? 'grid-column:1/-1;' : '' ?>">
        <div class="ac-header">
          <div class="ac-cat-icon" style="background:rgba(99,102,241,0.12);">📢</div>
          <div class="ac-meta">
            <div class="ac-cat-label"><?= strtoupper(htmlspecialchars($annonce['categorie'])) ?></div>
            <div class="ac-title"><?= htmlspecialchars($annonce['titre']) ?></div>
          </div>
        </div>
        <div class="ac-body">
          <div class="ac-text"><?= nl2br(htmlspecialchars($annonce['contenu'])) ?></div>
          <div class="ac-footer">
            <div class="ac-author">
              <div class="ac-author-ava" style="background:linear-gradient(135deg,#6366f1,#4f46e5);">MS</div>
              <div><div class="ac-author-name"><?= htmlspecialchars($annonce['auteur_nom'] ?? 'Apparitaire') ?></div></div>
            </div>
            <div class="ac-date"><?= date('d/m/Y H:i', strtotime($annonce['date_publication'])) ?></div>
          </div>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</div>

<script src="assets/js/valve.js"></script>
</body>
</html>
