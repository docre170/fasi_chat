<?php
require_once 'includes/header.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !in_array($role, ['doyen', 'vicedoyen'])) {
    header('Location: index.php');
    exit;
}

$objet = trim($_POST['objet'] ?? '');
$dateReunion = trim($_POST['date_reunion'] ?? '');
$heureReunion = trim($_POST['heure_reunion'] ?? '');
$lieu = trim($_POST['lieu'] ?? '');
$message = trim($_POST['message'] ?? '');

if (empty($objet) || empty($dateReunion) || empty($heureReunion) || empty($lieu)) {
    header('Location: ' . $utilisateur->getDashboardUrl() . '?erreur=' . urlencode('Champs obligatoires manquants.'));
    exit;
}

try {
    $utilisateur->convoquerReunion($objet, $dateReunion, $heureReunion, $lieu, $message ?: null);
    header('Location: ' . $utilisateur->getDashboardUrl() . '?succes=' . urlencode('Convocation envoyée avec succès.'));
} catch (Exception $e) {
    header('Location: ' . $utilisateur->getDashboardUrl() . '?erreur=' . urlencode($e->getMessage()));
}
exit;
