<?php
require_once 'includes/header.php';
if (!in_array($role, ['enseignant', 'assistant'])) { header('Location: index.php'); exit; }
require_once 'classes/MurPedagogique.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: ' . $utilisateur->getDashboardUrl()); exit; }

$coursId = (int)($_POST['cours_id'] ?? 0);
$contenu = trim($_POST['contenu'] ?? '');

if (empty($contenu) || $coursId <= 0) {
    header('Location: ' . $utilisateur->getDashboardUrl() . '?erreur=' . urlencode('Contenu obligatoire.'));
    exit;
}

try {
    $mur = new MurPedagogique();
    $mur->publier($utilisateur->getId(), $coursId, $contenu);
    header('Location: ' . $utilisateur->getDashboardUrl() . '?succes=' . urlencode('Publié sur le mur pédagogique.'));
} catch (Exception $e) {
    header('Location: ' . $utilisateur->getDashboardUrl() . '?erreur=' . urlencode($e->getMessage()));
}
exit;
