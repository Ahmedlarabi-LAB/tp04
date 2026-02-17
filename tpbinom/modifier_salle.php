<?php
session_start();


require_once "Classes/GestionSalle.php";
require_once "Classes/Salle.php";


$gestion = unserialize($_SESSION['gestionSalle']);
!empty($_POST["nom"]) ? $nom = trim($_POST["nom"]) : $nom = "";
if (strlen($nom) > 25 || strlen($nom) < 1 ) {
    header("location: index.php?error=".urlencode("Valeurs incorrect (supprimer) !"));
    exit();
}
if (!$gestion->verifierSalle($nom)) {
    header('location: index.php?error='.urlencode("Salle inexistante"));
    exit();
}

$gestion->changerDisponibilite($nom);

$_SESSION['gestionSalle'] = serialize($gestion);
header('location: index.php');
exit();