<?php
require_once 'classes/Session.php';
require_once 'classes/Utilisateur.php';

Session::demarrer();
$utilisateur = Session::getUtilisateur();
if ($utilisateur) {
    $utilisateur->deconnexion();
}
Session::detruire();
header('Location: index.php');
exit;
