<?php
require_once 'classes/Session.php';
Session::demarrer();
if (Session::estConnecte()) {
    $utilisateur = Session::getUtilisateur();
    if ($utilisateur) {
        header('Location: ' . $utilisateur->getDashboardUrl());
        exit;
    }
}
$erreur = $_GET['erreur'] ?? '';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>FasiChat Classroom — Connexion</title>
<link href="https://fonts.googleapis.com/css2?family=Sora:wght@300;400;500;600;700&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">
<link rel="stylesheet" href="assets/login.css">
</head>
<body>
<div class="bg-layer"></div>
<div class="grid-lines"></div>
<div class="orb orb-1"></div>
<div class="orb orb-2"></div>
<div class="orb orb-3"></div>

<div class="login-wrapper">
  <div class="left-panel">
    <div class="brand">
      <div class="brand-logo">💬</div>
      <div class="brand-name">Fasi<span>Chat</span></div>
      <div class="brand-sub">Classroom Edition &mdash; Plateforme Académique</div>
    </div>
    <div class="features">
      <div class="feature-item">
        <div class="feature-icon">📚</div>
        <div class="feature-text"><h4>Cours & Promotions</h4><p>Regroupez étudiants et enseignants par cours et promotion</p></div>
      </div>
      <div class="feature-item">
        <div class="feature-icon">🔒</div>
        <div class="feature-text"><h4>Messagerie Sécurisée</h4><p>Messages privés, publics et mur pédagogique selon les rôles</p></div>
      </div>
      <div class="feature-item">
        <div class="feature-icon">📁</div>
        <div class="feature-text"><h4>Partage de Fichiers</h4><p>PDF, vidéos, documents jusqu'à 20 Mo avec compression auto</p></div>
      </div>
      <div class="feature-item">
        <div class="feature-icon">📣</div>
        <div class="feature-text"><h4>Onglet Valve</h4><p>Annonces institutionnelles visibles par toute la communauté</p></div>
      </div>
    </div>
    <div class="left-bottom">© 2026 FasiChat Classroom. Tous droits réservés.</div>
  </div>

  <div class="right-panel">
    <div class="form-header">
      <h2>Bienvenue FreeDom</h2>
      <p>Connectez-vous à votre espace académique</p>
    </div>
    <?php if ($erreur): ?>
      <div style="background:rgba(239,68,68,0.1);color:#ef4444;padding:10px 16px;border-radius:10px;margin-bottom:16px;font-size:13px;font-weight:600;text-align:center;"><?= htmlspecialchars($erreur) ?></div>
    <?php endif; ?>
    <form action="login.php" method="post">
      <div class="form-group">
        <label class="form-label">Identifiant / Matricule</label>
        <div class="input-wrapper">
          <span class="input-icon">👤</span>
          <input type="text" name="identifiant" class="form-input" placeholder="Ex: ET2024001" required>
        </div>
      </div>
      <div class="form-group">
        <label class="form-label">Mot de passe</label>
        <div class="input-wrapper">
          <span class="input-icon">🔑</span>
          <input type="password" name="mot_de_passe" class="form-input" placeholder="password123" required>
        </div>
      </div>
      <button type="submit" class="btn-login">Se connecter →</button>
    </form>
    <div class="divider">Comptes de test</div>
    <div style="font-size:11px;color:var(--gray-400);text-align:center;line-height:1.8;">
      Doyen: admin001 / password123<br>
      Vice-Doyen: admin002 / password123<br>
      Apparitaire: admin003 / password123<br>
      Enseignant: ens001 / password123<br>
      Étudiant: ET2024001 / password123
    </div>
  </div>
</div>
<script src="assets/js/login.js"></script>
</body>
</html>
