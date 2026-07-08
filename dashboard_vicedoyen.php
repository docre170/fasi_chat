<?php
require_once 'includes/header.php';
if ($role !== 'vicedoyen') { Session::verifierAcces(['vicedoyen']); exit; }
$doyenId = null;
$stmtD = $db->prepare("SELECT id FROM utilisateurs WHERE role = 'doyen' LIMIT 1");
$stmtD->execute();
$doyen = $stmtD->fetch();
if ($doyen) $doyenId = $doyen['id'];
$messagesDoyen = $doyenId ? $utilisateur->getMessagesAvecDoyen() : [];
?>
<!DOCTYPE html>
<html lang="fr">
<head><meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1.0"><title>FasiChat — Vice-Doyen</title>
<link href="https://fonts.googleapis.com/css2?family=Sora:wght@300;400;500;600;700&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">
<link rel="stylesheet" href="assets/dashboard_vicedoyen.css"></head>
<body>
<div class="sidebar">
  <div class="sidebar-header"><div class="brand-mark">🏅</div><div class="brand-info"><h3>FasiChat Admin</h3><span>Espace Vice-Doyen</span></div></div>
  <div class="role-badge-sidebar"><div class="rdot"></div><span>VICE-DOYEN</span></div>
  <div class="nav-section">
    <div class="nav-section-label">Administration</div>
    <div class="nav-item active" onclick="setNav(this)"><div class="nav-icon" style="background:rgba(124,58,237,0.12);">📊</div><div><div class="nav-label">Tableau de bord</div><div class="nav-sub">Vue d'ensemble</div></div></div>
    <div class="nav-item" onclick="setNav(this)"><div class="nav-icon" style="background:rgba(245,158,11,0.12);">📅</div><div><div class="nav-label">Convoquer réunion</div><div class="nav-sub">Commission de recherche</div></div></div>
  </div>
  <div class="nav-section">
    <div class="nav-section-label">Communication</div>
    <div class="nav-item" onclick="location.href='valve.php'"><div class="nav-icon" style="background:rgba(124,58,237,0.12);">📣</div><div><div class="nav-label">Valve</div><div class="nav-sub">Tableau d'affichage</div></div></div>
    <div class="nav-item" onclick="document.getElementById('privSection').scrollIntoView({behavior:'smooth'})"><div class="nav-icon" style="background:rgba(220,38,38,0.12);">🔒</div><div><div class="nav-label">Message — Doyen</div><div class="nav-sub">Confidentiel</div></div></div>
  </div>
  <div class="sidebar-bottom">
    <div class="profile-ava"><div class="online-dot"></div>🏅</div>
    <div class="profile-info"><h4><?= htmlspecialchars($utilisateur->getNomComplet()) ?></h4><span>Vice-Doyen</span></div>
    <a href="logout.php" class="logout-btn">🚪</a>
  </div>
</div>
<div class="main-area">
  <div class="admin-topbar">
    <div><div class="topbar-title">Tableau de bord — Vice-Doyen</div><div class="topbar-sub">Faculté des Sciences</div></div>
    <div class="topbar-right">
      <button class="tb-btn ghost" onclick="location.href='valve.php'">📣 Valve</button>
      <button class="tb-btn primary" onclick="openModal()">📅 Convoquer une réunion</button>
    </div>
  </div>
  <div class="admin-content">
    <div class="stats-row">
      <div class="stat-card purple"><div class="stat-icon">🔬</div><div class="stat-number">8</div><div class="stat-label">Projets de recherche</div></div>
      <div class="stat-card blue"><div class="stat-icon">👨‍🏫</div><div class="stat-number">18</div><div class="stat-label">Enseignants-chercheurs</div></div>
      <div class="stat-card gold"><div class="stat-icon">📅</div><div class="stat-number">1</div><div class="stat-label">Convocation envoyée</div></div>
      <div class="stat-card green"><div class="stat-icon">📣</div><div class="stat-number">6</div><div class="stat-label">Annonces Valve</div></div>
    </div>
    <div class="two-col">
      <div class="card">
        <div class="card-header"><div class="card-title">📅 Convoquer une réunion</div><span class="conf-badge">🏅 Vice-Doyen uniquement</span></div>
        <form class="convoc-form" method="post" action="traiter_convocation.php">
          <div class="form-group"><label class="form-label">Objet *</label><input type="text" name="objet" class="form-input" placeholder="Commission de recherche..." required></div>
          <div class="form-row-2">
            <div class="form-group"><label class="form-label">Date *</label><input type="date" name="date_reunion" class="form-input" required></div>
            <div class="form-group"><label class="form-label">Heure *</label><input type="time" name="heure_reunion" class="form-input" required></div>
          </div>
          <div class="form-group"><label class="form-label">Lieu *</label><input type="text" name="lieu" class="form-input" placeholder="Salle..." required></div>
          <div class="form-group"><label class="form-label">Message</label><textarea name="message" class="form-textarea" placeholder="Ordre du jour..."></textarea></div>
          <button type="submit" class="send-btn">📨 Envoyer la convocation</button>
        </form>
      </div>
      <div style="display:flex;flex-direction:column;gap:16px;">
        <div class="card" id="privSection">
          <div class="card-header"><div class="card-title">🔒 Message privé — Doyen</div><span class="conf-badge">Confidentiel</span></div>
          <div class="priv-chat">
            <div class="priv-messages" id="privMsgs">
              <?php foreach ($messagesDoyen as $msg): ?>
              <div class="msg-row <?= $msg['expediteur_id'] == $utilisateur->getId() ? 'mine' : '' ?>">
                <div class="msg-av" style="background:linear-gradient(135deg,<?= $msg['expediteur_id'] == $utilisateur->getId() ? '#7c3aed,#5b21b6' : '#dc2626,#991b1b' ?>);"><?= strtoupper(substr($msg['expediteur_nom'], 0, 1)) ?></div>
                <div class="msg-group"><div class="bubble <?= $msg['expediteur_id'] == $utilisateur->getId() ? 'mine' : 'theirs' ?>"><?= htmlspecialchars($msg['contenu']) ?></div><div class="msg-time"><?= date('H:i', strtotime($msg['date_envoi'])) ?></div></div>
              </div>
              <?php endforeach; ?>
            </div>
            <form class="priv-input" method="post" action="envoyer_message.php">
              <input type="hidden" name="destinataire_id" value="<?= $doyenId ?>">
              <textarea name="contenu" class="priv-textarea" placeholder="Message confidentiel au Doyen..." rows="1" required></textarea>
              <button type="submit" class="priv-send">➤</button>
            </form>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
<div class="modal-overlay" id="convocModal" onclick="closeOut(event)">
  <div class="modal">
    <div class="modal-header"><span style="font-size:26px;">📅</span><div><h3>Convoquer une réunion</h3><p>Envoyée à tous les enseignants et assistants</p></div><button class="modal-close-btn" onclick="closeModal()">✕</button></div>
    <form class="modal-body" method="post" action="traiter_convocation.php">
      <div class="form-group"><label class="form-label">Objet *</label><input type="text" name="objet" class="form-input" required></div>
      <div class="form-row-2"><div class="form-group"><label class="form-label">Date *</label><input type="date" name="date_reunion" class="form-input" required></div><div class="form-group"><label class="form-label">Heure *</label><input type="time" name="heure_reunion" class="form-input" required></div></div>
      <div class="form-group"><label class="form-label">Lieu *</label><input type="text" name="lieu" class="form-input" required></div>
      <div class="form-group"><label class="form-label">Message</label><textarea name="message" class="form-textarea"></textarea></div>
      <div class="modal-footer"><button type="button" class="btn-cancel" onclick="closeModal()">Annuler</button><button type="submit" class="btn-send-modal">📨 Envoyer</button></div>
    </form>
  </div>
</div>
<script>
function setNav(el){document.querySelectorAll('.nav-item').forEach(n=>n.classList.remove('active'));el.classList.add('active');}
function openModal(){document.getElementById('convocModal').classList.add('open');}
function closeModal(){document.getElementById('convocModal').classList.remove('open');}
function closeOut(e){if(e.target.id==='convocModal')closeModal();}
</script>
</body>
</html>
