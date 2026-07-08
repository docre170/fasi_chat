<?php
require_once 'includes/header.php';
if (!in_array($role, ['enseignant', 'assistant'])) { Session::verifierAcces(['enseignant', 'assistant']); exit; }
$cours = $utilisateur->getCours();
$convocations = $utilisateur->getConvocationsRecues();
?>
<!DOCTYPE html>
<html lang="fr">
<head><meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1.0"><title>FasiChat — Dashboard Enseignant</title>
<link href="https://fonts.googleapis.com/css2?family=Sora:wght@300;400;500;600;700&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">
<link rel="stylesheet" href="assets/dashboard_enseignant.css"></head>
<body>
<div class="sidebar">
  <div class="sidebar-header"><div class="brand-mark">💬</div><div class="brand-info"><h3>FasiChat</h3><span>Espace Enseignant</span></div></div>
  <div class="nav-tabs">
    <button class="nav-tab active" onclick="showView('students',this)">👥 Étudiants</button>
    <button class="nav-tab" onclick="showView('mur',this)">📋 Mur</button>
    <button class="nav-tab" onclick="showView('msgs',this)">💬 Messages</button>
    <button class="nav-tab" onclick="location.href='valve.php'">📣 Valve</button>
  </div>
  <div class="conv-list">
    <div class="section-label">Mes Cours</div>
    <?php foreach ($cours as $c): ?>
    <div class="conv-item" onclick="selectConv(this,'<?= htmlspecialchars($c['nom']) ?>','📚','gradient(135deg,#3b82f6,#1d4ed8)','<?= htmlspecialchars($c['promotion_nom']) ?>','public')">
      <div class="avatar" style="background:linear-gradient(135deg,#3b82f6,#1d4ed8);">📚</div>
      <div class="conv-info"><div class="conv-name"><?= htmlspecialchars($c['nom']) ?></div><div class="conv-preview"><?= htmlspecialchars($c['promotion_nom']) ?></div></div>
    </div>
    <?php endforeach; ?>
    <div class="section-label">Convocations reçues</div>
    <?php foreach ($convocations as $conv): ?>
    <div class="conv-item">
      <div class="avatar" style="background:linear-gradient(135deg,#dc2626,#991b1b);">🏛</div>
      <div class="conv-info"><div class="conv-name"><?= htmlspecialchars($conv['expediteur_nom']) ?></div><div class="conv-preview"><?= htmlspecialchars($conv['objet']) ?></div></div>
      <div class="conv-meta"><div class="conv-time"><?= date('d/m', strtotime($conv['date_reunion'])) ?></div></div>
    </div>
    <?php endforeach; ?>
  </div>
  <div class="sidebar-profile">
    <div class="profile-avatar"><div class="online-dot"></div>👨‍🏫</div>
    <div class="profile-info"><h4><?= htmlspecialchars($utilisateur->getNomComplet()) ?></h4><span><?= ucfirst($role) ?></span></div>
    <div class="profile-actions"><a href="logout.php" class="icon-btn">🚪</a></div>
  </div>
</div>
<div class="main-area">
  <div class="chat-topbar">
    <div class="chat-topbar-avatar" style="background:linear-gradient(135deg,#3b82f6,#1d4ed8);">📚</div>
    <div class="chat-topbar-info"><h3 id="topbarTitle">Mes Cours</h3><p id="topbarSub">Sélectionnez un cours</p></div>
    <div class="topbar-actions">
      <button class="topbar-btn" onclick="showView('students',null)">👥 Étudiants</button>
      <button class="topbar-btn" onclick="showView('mur',null)">📋 Mur péda.</button>
      <button class="topbar-btn primary" onclick="showView('msgs',null)">💬 Messagerie</button>
    </div>
  </div>
  <div class="students-panel visible" id="view-students">
    <div class="panel-header"><div><h2>Liste des étudiants</h2><p>Sélectionnez un cours pour voir les étudiants</p></div></div>
    <div class="students-grid">
      <?php if (!empty($cours)): ?>
      <?php $etudiants = $utilisateur->getEtudiants($cours[0]['id']); ?>
      <?php foreach ($etudiants as $e): ?>
      <div class="student-card">
        <div class="sc-header">
          <div class="sc-avatar" style="background:linear-gradient(135deg,#0ea5e9,#0284c7);"><?= strtoupper(substr($e['nom_complet'], 0, 2)) ?></div>
          <div><div class="sc-name"><?= htmlspecialchars($e['nom_complet']) ?></div><div class="sc-matric"><?= htmlspecialchars($e['matricule']) ?></div></div>
        </div>
        <div class="sc-stats"><span class="sc-tag <?= $e['est_en_ligne'] ? 'tag-online' : 'tag-offline' ?>">● <?= $e['est_en_ligne'] ? 'En ligne' : 'Hors ligne' ?></span></div>
        <div class="sc-actions">
          <form method="post" action="envoyer_message.php" style="display:inline">
            <input type="hidden" name="destinataire_id" value="<?= $e['id'] ?>">
            <input type="hidden" name="contenu" value="">
            <button type="button" class="sc-btn msg" onclick="showView('msgs',null);alert('Sélectionnez un cours depuis la barre latérale')">💬 Message</button>
          </form>
        </div>
      </div>
      <?php endforeach; ?>
      <?php endif; ?>
    </div>
  </div>
  <div class="mur-panel" id="view-mur" style="display:none;">
    <div class="mur-compose">
      <h3>📋 Publier sur le mur pédagogique</h3>
      <form method="post" action="publier_mur.php">
        <input type="hidden" name="cours_id" value="<?= $cours[0]['id'] ?? '' ?>">
        <textarea name="contenu" class="mur-textarea" placeholder="Rédigez une question, un rappel ou une annonce..." required></textarea>
        <div class="mur-footer"><button type="submit" class="publish-btn">Publier →</button></div>
      </form>
    </div>
  </div>
  <div class="chat-messages" id="view-msgs" style="display:none;">
    <div class="date-sep">Messages publics du cours</div>
    <?php if (!empty($cours)): ?>
    <?php $stmt = $db->prepare("SELECT m.*, u.nom_complet as expediteur_nom, u.role as expediteur_role FROM messages m JOIN utilisateurs u ON m.expediteur_id = u.id WHERE m.cours_id = ? AND m.type_message = 'public' ORDER BY m.date_envoi DESC LIMIT 20"); $stmt->execute([$cours[0]['id']]); $msgs = array_reverse($stmt->fetchAll()); ?>
    <?php foreach ($msgs as $msg): ?>
    <div class="msg-row <?= $msg['expediteur_id'] == $utilisateur->getId() ? 'mine' : '' ?>">
      <div class="msg-avatar" style="background:linear-gradient(135deg,#3b82f6,#1d4ed8);"><?= strtoupper(substr($msg['expediteur_nom'], 0, 2)) ?></div>
      <div class="msg-group">
        <div class="msg-sender"><?= htmlspecialchars($msg['expediteur_nom']) ?> · <?= date('H:i', strtotime($msg['date_envoi'])) ?></div>
        <div class="bubble <?= $msg['expediteur_id'] == $utilisateur->getId() ? 'mine' : 'theirs' ?>"><?= htmlspecialchars($msg['contenu']) ?></div>
      </div>
    </div>
    <?php endforeach; ?>
    <?php endif; ?>
  </div>
  <div class="chat-input-area">
    <form class="input-row" method="post" action="envoyer_message.php">
      <input type="hidden" name="cours_id" value="<?= $cours[0]['id'] ?? '' ?>">
      <div class="msg-textarea-wrap">
        <textarea class="msg-textarea" name="contenu" placeholder="Écrire un message..." rows="1" required></textarea>
      </div>
      <button type="submit" class="send-btn">➤</button>
    </form>
  </div>
</div>
<script>
function setNav(el){document.querySelectorAll('.nav-item').forEach(n=>n.classList.remove('active'));el.classList.add('active');}
function showView(view,btn){
  ['students','mur','msgs'].forEach(v=>{document.getElementById('view-'+v)?document.getElementById('view-'+v).style.display=v===view?'':'none':null;});
  if(btn) document.querySelectorAll('.nav-tab').forEach(t=>t.classList.remove('active'));
  if(btn) btn.classList.add('active');
}
function selectConv(el,title,icon,bg,sub,type){
  document.querySelectorAll('.conv-item').forEach(i=>i.classList.remove('active'));
  el.classList.add('active');
  document.getElementById('topbarTitle').textContent=title||'Conversation';
  document.getElementById('topbarSub').textContent=sub||'';
}
</script>
</body>
</html>
