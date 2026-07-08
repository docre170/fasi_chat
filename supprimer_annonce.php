<?php
require_once 'includes/header.php';
if ($role !== 'apparitaire') { header('Location: index.php'); exit; }
require_once 'classes/ValveManagement.php';

$annonceId = (int)($_GET['id'] ?? 0);
if ($annonceId <= 0) { header('Location: dashboard_apparitaire.php'); exit; }

try {
    $valve = new Valve();
    $valve->supprimerAnnonce($annonceId);
    header('Location: dashboard_apparitaire.php?succes=' . urlencode('Annonce supprimée.'));
} catch (Exception $e) {
    header('Location: dashboard_apparitaire.php?erreur=' . urlencode($e->getMessage()));
}
exit;
