<?php
require_once 'includes/header.php';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>FasiChat — Dashboard Étudiant</title>
<link href="https://fonts.googleapis.com/css2?family=Sora:wght@300;400;500;600;700&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">
<link rel="stylesheet" href="assets/etudiant.css">
</head>
<body>

<div class="sidebar">
  <div class="sidebar-header">
    <div class="brand-mark">💬</div>
    <div class="brand-info">
      <h3>FasiChat</h3>
      <span>Classroom Edition</span>
    </div>
  </div>

  <div class="nav-tabs">
    <button class="nav-tab active" onclick="switchTab(this,'msgs')">💬 Messages</button>
    <button class="nav-tab" onclick="switchTab(this,'cours')">📚 Cours</button>
    <button class="nav-tab" onclick="location.href='valve.php'">📣 Valve</button>
  </div>

  <div class="sidebar-search">
    <div class="search-wrap">
      <span class="search-icon">🔍</span>
      <input type="text" class="search-input" placeholder="Rechercher...">
    </div>
  </div>

  <div class="conv-list" id="msgs-panel">
    <div class="section-label">Cours Publics</div>
    <?php
    $db = Database::getInstance()->getPdo();
    $stmt = $db->prepare("SELECT c.*, p.nom as promotion_nom FROM cours c JOIN promotions p ON c.promotion_id = p.id WHERE p.id = ?");
    $stmt->execute([$utilisateur->getPromotionId()]);
    $cours = $stmt->fetchAll();
    foreach ($cours as $c):
    ?>
    <div class="conv-item active" onclick="selectConv(this)">
      <div class="avatar avatar-group">👥</div>
      <div class="conv-info">
        <div class="conv-name"><?= htmlspecialchars($c['nom']) ?> — <?= htmlspecialchars($c['promotion_nom']) ?></div>
        <div class="conv-preview">Cliquez pour voir les messages</div>
      </div>
    </div>
    <?php endforeach; ?>

    <div class="section-label">Messages Privés</div>
    <?php
    $stmt = $db->prepare("SELECT DISTINCT u.id, u.nom_complet FROM messages m JOIN utilisateurs u ON (m.expediteur_id = u.id OR m.destinataire_id = u.id) WHERE (m.expediteur_id = ? OR m.destinataire_id = ?) AND u.id != ? AND u.role = 'etudiant' LIMIT 5");
    $stmt->execute([$utilisateur->getId(), $utilisateur->getId(), $utilisateur->getId()]);
    $contacts = $stmt->fetchAll();
    foreach ($contacts as $contact):
    ?>
    <div class="conv-item" onclick="selectConv(this)">
      <div class="avatar avatar-blue" style="font-size:13px;font-weight:700;"><?= strtoupper(substr($contact['nom_complet'], 0, 2)) ?></div>
      <div class="conv-info">
        <div class="conv-name"><?= htmlspecialchars($contact['nom_complet']) ?></div>
      </div>
    </div>
    <?php endforeach; ?>
  </div>

  <div class="sidebar-profile">
    <div class="profile-avatar">
      <div class="online-dot"></div>
      🎓
    </div>
    <div class="profile-info">
      <h4><?= htmlspecialchars($utilisateur->getNomComplet()) ?></h4>
      <span>Étudiant · <?= htmlspecialchars($utilisateur->getMatricule()) ?></span>
    </div>
    <div class="profile-actions">
      <a href="logout.php" class="icon-btn" title="Déconnexion">🚪</a>
    </div>
  </div>
</div>

<div class="main-area">
  <div class="chat-topbar">
    <div class="chat-topbar-avatar">👥</div>
    <div class="chat-topbar-info">
      <h3>Messagerie</h3>
      <p>Bienvenue sur FasiChat Classroom</p>
    </div>
    <div class="topbar-actions">
      <button class="topbar-btn" title="Membres">👥</button>
      <button class="topbar-btn" title="Fichiers">📁</button>
    </div>
  </div>

  <div class="chat-messages" id="messages">
    <div class="date-sep">Aujourd'hui</div>
    <?php
    $stmt = $db->prepare("
      SELECT m.*, u.nom_complet as expediteur_nom, u.role as expediteur_role
      FROM messages m
      JOIN utilisateurs u ON m.expediteur_id = u.id
      WHERE m.cours_id IN (SELECT id FROM cours WHERE promotion_id = ?) AND m.type_message = 'public'
      ORDER BY m.date_envoi DESC LIMIT 20
    ");
    $stmt->execute([$utilisateur->getPromotionId()]);
    $messages = array_reverse($stmt->fetchAll());
    foreach ($messages as $msg):
      $isMine = $msg['expediteur_id'] == $utilisateur->getId();
    ?>
    <div class="msg-row <?= $isMine ? 'mine' : '' ?>">
      <div class="msg-avatar" style="background:linear-gradient(135deg,#3b82f6,#1d4ed8);"><?= strtoupper(substr($msg['expediteur_nom'], 0, 2)) ?></div>
      <div class="msg-group">
        <div class="msg-sender"><?= htmlspecialchars($msg['expediteur_nom']) ?> · <?= date('H:i', strtotime($msg['date_envoi'])) ?></div>
        <div class="bubble <?= $isMine ? 'mine' : 'theirs' ?>"><?= htmlspecialchars($msg['contenu']) ?></div>
        <div class="msg-meta"><?= date('H:i', strtotime($msg['date_envoi'])) ?></div>
      </div>
    </div>
    <?php endforeach; ?>
  </div>

  <div class="chat-input-area">
    <div class="input-toolbar">
      <button class="toolbar-btn">📎 Fichier</button>
      <button class="toolbar-btn">🖼 Image</button>
      <button class="toolbar-btn">🎥 Vidéo</button>
      <button class="toolbar-btn">📊 PDF</button>
    </div>
    <form class="input-row" method="post" action="envoyer_message.php">
      <input type="hidden" name="cours_id" value="<?= $cours[0]['id'] ?? '' ?>">
      <div class="msg-textarea-wrap">
        <textarea class="msg-textarea" name="contenu" placeholder="Écrire un message..." rows="1" required></textarea>
      </div>
      <button type="submit" class="send-btn">➤</button>
    </form>
  </div>
</div>

<div class="right-panel">
  <div class="panel-section">
    <div class="panel-title">Profil</div>
    <div class="info-card">
      <h4><?= htmlspecialchars($utilisateur->getNomComplet()) ?></h4>
      <p>Matricule: <?= htmlspecialchars($utilisateur->getMatricule()) ?></p>
      <p>Email: <?= htmlspecialchars($utilisateur->getEmail()) ?></p>
    </div>
  </div>
</div>

<script src="assets/js/etudiant.js"></script>
</body>
</html>
