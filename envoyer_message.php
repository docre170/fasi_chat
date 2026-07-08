<?php
require_once 'includes/header.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

$contenu = trim($_POST['contenu'] ?? '');
$coursId = $_POST['cours_id'] ?? null;
$destinataireId = $_POST['destinataire_id'] ?? null;

if (empty($contenu)) {
    header('Location: ' . $utilisateur->getDashboardUrl() . '?erreur=' . urlencode('Message vide.'));
    exit;
}

$db = Database::getInstance()->getPdo();

if ($destinataireId) {
    $stmt = $db->prepare("INSERT INTO messages (expediteur_id, destinataire_id, contenu, type_message) VALUES (?, ?, ?, 'prive')");
    $stmt->execute([$utilisateur->getId(), (int)$destinataireId, $contenu]);
} elseif ($coursId) {
    $stmt = $db->prepare("INSERT INTO messages (expediteur_id, cours_id, contenu, type_message) VALUES (?, ?, ?, 'public')");
    $stmt->execute([$utilisateur->getId(), (int)$coursId, $contenu]);
} else {
    header('Location: ' . $utilisateur->getDashboardUrl() . '?erreur=' . urlencode('Aucune destination.'));
    exit;
}

header('Location: ' . $utilisateur->getDashboardUrl());
exit;
