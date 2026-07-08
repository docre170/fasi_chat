<?php
require_once __DIR__ . '/classes/Session.php';
require_once __DIR__ . '/classes/Utilisateur.php';
require_once __DIR__ . '/classes/Etudiant.php';
require_once __DIR__ . '/classes/Enseignant.php';
require_once __DIR__ . '/classes/Assistant.php';
require_once __DIR__ . '/classes/Doyen.php';
require_once __DIR__ . '/classes/ViceDoyen.php';
require_once __DIR__ . '/classes/Apparitaire.php';
require_once __DIR__ . '/config/Database.php';
Session::verifierAcces();
$utilisateur = Session::getUtilisateur();
$role = $utilisateur->getRole();
?>
