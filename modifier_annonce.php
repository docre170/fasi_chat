<?php
require_once 'includes/header.php';
if ($role !== 'apparitaire') { header('Location: index.php'); exit; }
require_once 'classes/ValveManagement.php';

$valve = new Valve();
$annonceId = (int)($_GET['id'] ?? $_POST['id'] ?? 0);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $titre = trim($_POST['titre'] ?? '');
    $contenu = trim($_POST['contenu'] ?? '');
    $categorie = $_POST['categorie'] ?? 'information';
    if (empty($titre) || empty($contenu)) {
        header('Location: modifier_annonce.php?id=' . $annonceId . '&erreur=' . urlencode('Titre et contenu obligatoires.'));
        exit;
    }
    try {
        $valve->modifierAnnonce($annonceId, $titre, $contenu, $categorie);
        header('Location: dashboard_apparitaire.php?succes=' . urlencode('Annonce modifiée.'));
    } catch (Exception $e) {
        header('Location: dashboard_apparitaire.php?erreur=' . urlencode($e->getMessage()));
    }
    exit;
}

$annonce = $valve->getAnnonceParId($annonceId);
if (!$annonce) { header('Location: dashboard_apparitaire.php?erreur=' . urlencode('Annonce introuvable.')); exit; }
?>
<!DOCTYPE html>
<html lang="fr">
<head><meta charset="UTF-8"><title>Modifier l'annonce</title>
<link href="https://fonts.googleapis.com/css2?family=Sora:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="assets/dashboard_apparitaire.css"></head>
<body style="padding:40px;font-family:'Sora',sans-serif;">
<h2>✏️ Modifier l'annonce</h2>
<form method="post">
  <input type="hidden" name="id" value="<?= $annonceId ?>">
  <div class="form-group"><label class="form-label">Titre</label><input type="text" name="titre" class="form-input" value="<?= htmlspecialchars($annonce['titre']) ?>" required></div>
  <div class="form-group"><label class="form-label">Catégorie</label>
    <select name="categorie" class="form-select">
      <?php foreach (['information','urgent','convocation','academique'] as $cat): ?>
      <option value="<?= $cat ?>" <?= $annonce['categorie'] === $cat ? 'selected' : '' ?>><?= ucfirst($cat) ?></option>
      <?php endforeach; ?>
    </select>
  </div>
  <div class="form-group"><label class="form-label">Contenu</label><textarea name="contenu" class="form-textarea" rows="8" required><?= htmlspecialchars($annonce['contenu']) ?></textarea></div>
  <button type="submit" class="btn-ok" style="padding:12px 24px;background:#4f46e5;color:white;border:none;border-radius:10px;cursor:pointer;font-weight:600;">💾 Enregistrer</button>
  <a href="dashboard_apparitaire.php" style="margin-left:10px;color:var(--gray-400);">Annuler</a>
</form>
</body>
</html>
