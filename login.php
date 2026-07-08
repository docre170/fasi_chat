<?php
require_once 'classes/Session.php';
require_once 'classes/Utilisateur.php';
require_once 'classes/Etudiant.php';
require_once 'classes/Enseignant.php';
require_once 'classes/Assistant.php';
require_once 'classes/Doyen.php';
require_once 'classes/ViceDoyen.php';
require_once 'classes/Apparitaire.php';

Session::demarrer();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

$identifiant = trim($_POST['identifiant'] ?? '');
$motDePasse = $_POST['mot_de_passe'] ?? '';

if (empty($identifiant) || empty($motDePasse)) {
    header('Location: index.php?erreur=' . urlencode('Veuillez remplir tous les champs.'));
    exit;
}

$utilisateur = Utilisateur::connexion($identifiant, $motDePasse);

if ($utilisateur) {
    Session::connecter($utilisateur);
    header('Location: ' . $utilisateur->getDashboardUrl());
    exit;
} else {
    header('Location: index.php?erreur=' . urlencode('Identifiant ou mot de passe incorrect.'));
    exit;
}
