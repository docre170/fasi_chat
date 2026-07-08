<?php
require_once 'includes/header.php';
if ($role !== 'apparitaire') { header('Location: index.php'); exit; }
require_once 'classes/ValveManagement.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: dashboard_apparitaire.php'); exit; }

$titre = trim($_POST['titre'] ?? '');
$contenu = trim($_POST['contenu'] ?? '');
$categorie = $_POST['categorie'] ?? 'information';
$dateExpiration = $_POST['date_expiration'] ?? null;

if (empty($titre) || empty($contenu)) {
    header('Location: dashboard_apparitaire.php?erreur=' . urlencode('Titre et contenu obligatoires.'));
    exit;
}

try {
    $valve = new Valve();
    $valve->publierAnnonce($utilisateur->getId(), $titre, $contenu, $categorie, $dateExpiration ?: null);
    header('Location: dashboard_apparitaire.php?succes=' . urlencode('Annonce publiée avec succès.'));
} catch (Exception $e) {
    header('Location: dashboard_apparitaire.php?erreur=' . urlencode($e->getMessage()));
}
exit;
