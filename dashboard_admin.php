<?php
require_once 'includes/header.php';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>FasiChat — Dashboard Administratif</title>
<link href="https://fonts.googleapis.com/css2?family=Sora:wght@300;400;500;600;700&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">
<link rel="stylesheet" href="assets/dashboard_admin.css">
</head>
<body>
<div class="sidebar">
  <div class="sidebar-header">
    <div class="brand-mark">🏛</div>
    <div class="brand-info"><h3>FasiChat Admin</h3><span>Espace Administratif</span></div>
  </div>
  <div class="role-badge-sidebar">
    <div class="rdot"></div>
    <span>DOYEN — Accès complet</span>
  </div>
  <div class="nav-section">
    <div class="nav-section-label">Administration</div>
    <div class="nav-item active" onclick="setNav(this)">
      <div class="nav-icon" style="background:rgba(79,163,224,0.12);">📊</div>
      <div><div class="nav-label">Tableau de bord</div><div class="nav-sub">Vue d'ensemble</div></div>
    </div>
    <div class="nav-item" onclick="setNav(this)">
      <div class="nav-icon" style="background:rgba(245,158,11,0.12);">📅</div>
      <div><div class="nav-label">Convoquer réunion</div><div class="nav-sub">Enseignants &amp; Assistants</div></div>
    </div>
    <div class="nav-item" onclick="setNav(this)">
      <div class="nav-icon" style="background:rgba(34,197,94,0.12);">👥</div>
      <div><div class="nav-label">Utilisateurs</div><div class="nav-sub">Gérer les comptes</div></div>
    </div>
  </div>
  <div class="nav-section">
    <div class="nav-section-label">Communication</div>
    <div class="nav-item" onclick="location.href='valve.php'">
      <div class="nav-icon" style="background:rgba(124,58,237,0.12);">📣</div>
      <div><div class="nav-label">Valve</div><div class="nav-sub">Tableau d'affichage</div></div>
    </div>
    <div class="nav-item" onclick="setNav(this)">
      <div class="nav-icon" style="background:rgba(239,68,68,0.12);">💬</div>
      <div><div class="nav-label">Messages privés</div><div class="nav-sub">Doyen ↔ Vice-Doyen</div></div>
    </div>
  </div>
  <div class="sidebar-bottom">
    <div class="profile-row">
      <div class="profile-ava"><div class="online-dot"></div>🏛</div>
      <div class="profile-info"><h4><?= htmlspecialchars($utilisateur->getNomComplet()) ?></h4><span>Doyen de la Faculté</span></div>
      <a href="logout.php" class="logout-btn">🚪</a>
    </div>
  </div>
</div>

<div class="main-area">
  <div class="admin-topbar">
    <div>
      <div class="topbar-title">Tableau de bord — Doyen</div>
      <div class="topbar-sub">Faculté des Sciences &amp; Technologies</div>
    </div>
    <div class="topbar-right">
      <button class="tb-btn ghost" onclick="location.href='valve.php'">📣 Valve</button>
      <button class="tb-btn primary" onclick="openConvocModal()">📅 Convoquer une réunion</button>
    </div>
  </div>

  <div class="admin-content">
    <?php $stats = $utilisateur->getStatistiques(); ?>
    <div class="stats-row">
      <div class="stat-card blue">
        <div class="stat-icon">🎓</div>
        <div class="stat-number"><?= $stats['etudiants'] ?></div>
        <div class="stat-label">Étudiants inscrits</div>
      </div>
      <div class="stat-card gold">
        <div class="stat-icon">👨‍🏫</div>
        <div class="stat-number"><?= $stats['enseignants'] ?></div>
        <div class="stat-label">Enseignants actifs</div>
      </div>
      <div class="stat-card green">
        <div class="stat-icon">📚</div>
        <div class="stat-number"><?= $stats['cours'] ?></div>
        <div class="stat-label">Cours en cours</div>
      </div>
      <div class="stat-card red">
        <div class="stat-icon">📅</div>
        <div class="stat-number"><?= $stats['convocations'] ?></div>
        <div class="stat-label">Convocations ce mois</div>
      </div>
    </div>

    <div class="two-col">
      <div class="card">
        <div class="card-header">
          <div class="card-title">👥 Utilisateurs récents</div>
        </div>
        <div style="overflow-x:auto;">
          <table class="users-table">
            <thead><tr><th>Utilisateur</th><th>Rôle</th><th>Statut</th></tr></thead>
            <tbody>
              <?php foreach ($stats['utilisateursRecents'] as $u): ?>
              <tr>
                <td><div class="user-cell"><div class="user-row-ava" style="background:linear-gradient(135deg,#6366f1,#4f46e5);"><?= strtoupper(substr($u['nom_complet'], 0, 2)) ?></div><div><div class="user-name"><?= htmlspecialchars($u['nom_complet']) ?></div><div class="user-email"><?= htmlspecialchars($u['email']) ?></div></div></div></td>
                <td><span class="role-pill"><?= htmlspecialchars($u['role']) ?></span></td>
                <td><span class="status-dot-sm <?= $u['est_en_ligne'] ? 'dot-online' : 'dot-offline' ?>"></span><span style="font-size:11px;font-weight:600;"><?= $u['est_en_ligne'] ? 'En ligne' : 'Hors ligne' ?></span></td>
              </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      </div>

      <div style="display:flex;flex-direction:column;gap:16px;">
        <div class="card">
          <div class="card-header"><div class="card-title">📅 Convocation rapide</div></div>
          <form class="convoc-form" method="post" action="traiter_convocation.php">
            <div class="form-group">
              <label class="form-label">Objet de la réunion *</label>
              <input type="text" name="objet" class="form-input" placeholder="Ex: Conseil pédagogique S5..." required>
            </div>
            <div class="form-row-2">
              <div class="form-group">
                <label class="form-label">Date *</label>
                <input type="date" name="date_reunion" class="form-input" required>
              </div>
              <div class="form-group">
                <label class="form-label">Heure *</label>
                <input type="time" name="heure_reunion" class="form-input" required>
              </div>
            </div>
            <div class="form-group">
              <label class="form-label">Lieu / Lien</label>
              <input type="text" name="lieu" class="form-input" placeholder="Salle A-12 ou lien Meet..." required>
            </div>
            <div class="form-group">
              <label class="form-label">Message (optionnel)</label>
              <textarea name="message" class="form-textarea" placeholder="Précisez l'ordre du jour..."></textarea>
            </div>
            <button type="submit" class="send-convoc-btn">📨 Envoyer la convocation</button>
          </form>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- CONVOCATION MODAL -->
<div class="modal-overlay" id="convocModal" onclick="closeModalOutside(event)">
  <div class="modal">
    <div class="modal-header">
      <div class="modal-header-icon">📅</div>
      <div><h3>Convoquer une réunion</h3><p>Envoyée à tous les enseignants et assistants</p></div>
      <button class="modal-close-btn" onclick="closeConvocModal()">✕</button>
    </div>
    <form class="modal-body" method="post" action="traiter_convocation.php">
      <div class="form-group">
        <label class="form-label">Objet *</label>
        <input type="text" name="objet" class="form-input" required>
      </div>
      <div class="form-row-2">
        <div class="form-group">
          <label class="form-label">Date *</label>
          <input type="date" name="date_reunion" class="form-input" required>
        </div>
        <div class="form-group">
          <label class="form-label">Heure *</label>
          <input type="time" name="heure_reunion" class="form-input" required>
        </div>
      </div>
      <div class="form-group">
        <label class="form-label">Lieu *</label>
        <input type="text" name="lieu" class="form-input" placeholder="Salle ou lien..." required>
      </div>
      <div class="form-group">
        <label class="form-label">Message</label>
        <textarea name="message" class="form-textarea"></textarea>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn-cancel" onclick="closeConvocModal()">Annuler</button>
        <button type="submit" class="btn-send">📨 Envoyer la convocation</button>
      </div>
    </form>
  </div>
</div>

<script src="assets/js/dashboard_admin.js"></script>
<script>
function setNav(el){document.querySelectorAll('.nav-item').forEach(n=>n.classList.remove('active'));el.classList.add('active');}
function openConvocModal(){document.getElementById('convocModal').classList.add('open');}
function closeConvocModal(){document.getElementById('convocModal').classList.remove('open');}
function closeModalOutside(e){if(e.target===document.getElementById('convocModal'))closeConvocModal();}
</script>
</body>
</html>
