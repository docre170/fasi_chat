<?php
require_once 'includes/header.php';
if ($role !== 'apparitaire') { Session::verifierAcces(['apparitaire']); exit; }
require_once 'classes/ValveManagement.php';
$valve = new Valve();
$annonces = $valve->getToutesLesAnnonces();
$stats = $utilisateur->getStatistiquesValve();
?>
<!DOCTYPE html>
<html lang="fr">
<head><meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1.0"><title>FasiChat — Apparitaire</title>
<link href="https://fonts.googleapis.com/css2?family=Sora:wght@300;400;500;600;700&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">
<link rel="stylesheet" href="assets/dashboard_apparitaire.css"></head>
<body>
<div class="sidebar">
  <div class="sidebar-header"><div class="brand-mark">🗂</div><div class="brand-info"><h3>FasiChat</h3><span>Espace Apparitaire</span></div></div>
  <div class="role-badge"><div class="rdot"></div><span>APPARITAIRE — Gestion du Valve</span></div>
  <div class="nav-section">
    <div class="nav-label-section">Gestion Valve</div>
    <div class="nav-item active"><div class="nav-icon" style="background:rgba(99,102,241,0.12);">📊</div><div><div class="nl">Tableau de bord</div><div class="ns">Vue d'ensemble</div></div></div>
    <div class="nav-item" onclick="openModal()"><div class="nav-icon" style="background:rgba(34,197,94,0.12);">➕</div><div><div class="nl">Nouvelle annonce</div><div class="ns">Publier sur le Valve</div></div></div>
    <div class="nav-item" onclick="location.href='valve.php'"><div class="nav-icon" style="background:rgba(124,58,237,0.12);">📣</div><div><div class="nl">Voir le Valve public</div><div class="ns">Vue utilisateur</div></div></div>
  </div>
  <div class="sidebar-bottom">
    <div class="profile-ava"><div class="online-dot"></div>🗂</div>
    <div class="pi"><h4><?= htmlspecialchars($utilisateur->getNomComplet()) ?></h4><span>Apparitaire</span></div>
    <a href="logout.php" class="logout-btn">🚪</a>
  </div>
</div>
<div class="main-area">
  <div class="topbar">
    <div><div class="topbar-title">Gestion du Valve</div><div class="topbar-sub">Tableau d'affichage officiel</div></div>
    <div class="topbar-right">
      <button class="tb-btn ghost" onclick="location.href='valve.php'">👁 Voir le Valve</button>
      <button class="tb-btn primary" onclick="openModal()">➕ Nouvelle annonce</button>
    </div>
  </div>
  <div class="content">
    <?php if (isset($_GET['succes'])): ?><div style="background:rgba(34,197,94,0.1);color:#16a34a;padding:10px 16px;border-radius:10px;margin-bottom:16px;font-weight:600;"><?= htmlspecialchars($_GET['succes']) ?></div><?php endif; ?>
    <?php if (isset($_GET['erreur'])): ?><div style="background:rgba(239,68,68,0.1);color:#ef4444;padding:10px 16px;border-radius:10px;margin-bottom:16px;font-weight:600;"><?= htmlspecialchars($_GET['erreur']) ?></div><?php endif; ?>
    <div class="stats-row">
      <div class="stat-card sc-indigo"><div class="si">📣</div><div class="sn"><?= $stats['total'] ?></div><div class="sl">Annonces actives</div></div>
      <div class="stat-card sc-red"><div class="si">🚨</div><div class="sn"><?= $stats['urgences'] ?></div><div class="sl">Urgences</div></div>
      <div class="stat-card sc-gold"><div class="si">📅</div><div class="sn"><?= $stats['convocations'] ?></div><div class="sl">Convocations</div></div>
      <div class="stat-card sc-green"><div class="si">👁</div><div class="sn"><?= $stats['vuesAujourdhui'] ?></div><div class="sl">Vues aujourd'hui</div></div>
    </div>
    <div class="card">
      <div class="card-header"><div class="card-title">📋 Annonces publiées (<?= count($annonces) ?>)</div></div>
      <div class="annonces-list">
        <?php if (empty($annonces)): ?><div style="padding:20px;text-align:center;color:var(--gray-400);">Aucune annonce publiée.</div><?php endif; ?>
        <?php foreach ($annonces as $a): ?>
        <div class="annonce-item">
          <div class="ai-body">
            <div class="ai-cat-tag" style="color:<?= $a['categorie'] === 'urgent' ? '#ef4444' : ($a['categorie'] === 'convocation' ? '#d97706' : '#16a34a') ?>;"><?= strtoupper(htmlspecialchars($a['categorie'])) ?></div>
            <div class="ai-title"><?= htmlspecialchars($a['titre']) ?></div>
            <div class="ai-preview"><?= htmlspecialchars(substr($a['contenu'], 0, 100)) ?>...</div>
            <div class="ai-meta"><span><?= date('d/m/Y H:i', strtotime($a['date_publication'])) ?></span></div>
          </div>
          <div class="ai-actions">
            <a href="modifier_annonce.php?id=<?= $a['id'] ?>" class="ai-btn edit">✏</a>
            <a href="supprimer_annonce.php?id=<?= $a['id'] ?>" class="ai-btn del" onclick="return confirm('Supprimer cette annonce ?')">🗑</a>
          </div>
        </div>
        <?php endforeach; ?>
      </div>
    </div>
  </div>
</div>
<div class="modal-overlay" id="modal" onclick="closeOut(event)">
  <div class="modal">
    <div class="modal-hdr"><span style="font-size:26px;">📣</span><div><h3>Nouvelle annonce Valve</h3><p>Visible par tous les utilisateurs</p></div><button class="modal-close" onclick="closeModal()">✕</button></div>
    <form class="modal-body" method="post" action="publier_annonce.php">
      <div class="form-group"><label class="form-label">Titre *</label><input type="text" name="titre" class="form-input" required></div>
      <div class="form-group"><label class="form-label">Catégorie *</label>
        <select name="categorie" class="form-select">
          <option value="information">📢 Information</option>
          <option value="urgent">🚨 Urgent</option>
          <option value="convocation">📅 Convocation</option>
          <option value="academique">🎓 Académique</option>
        </select>
      </div>
      <div class="form-group"><label class="form-label">Contenu *</label><textarea name="contenu" class="form-textarea" required></textarea></div>
      <div class="form-group"><label class="form-label">Date d'expiration</label><input type="date" name="date_expiration" class="form-input"></div>
      <div class="modal-footer">
        <button type="button" class="btn-cancel" onclick="closeModal()">Annuler</button>
        <button type="submit" class="btn-ok">📣 Publier sur le Valve</button>
      </div>
    </form>
  </div>
</div>
<script>
function openModal(){document.getElementById('modal').classList.add('open');}
function closeModal(){document.getElementById('modal').classList.remove('open');}
function closeOut(e){if(e.target.id==='modal')closeModal();}
</script>
</body>
</html>
