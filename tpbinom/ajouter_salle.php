<?php

session_start();
if (!empty($_POST['nomAjout'])) {
    $nom = trim($_POST['nomAjout']);
} else {
    header("location: index.php");
    exit();
}
if (!empty($_POST['localisation'])) {
    $localisation = trim($_POST['localisation']);
}else {
    header("location: index.php");
    exit();
}

if (!empty($_POST['capacite'])) {
    $capacite =(int) $_POST['capacite'];

} else {
    header("location: index.php");
    exit();
}


if ((intval($capacite) < 0 || intval($capacite) >= 150) || (strlen($nom) > 25 || strlen($nom) < 1 ) || (strlen($localisation) > 10 || strlen($localisation) < 1 )) {
    header("location: index.php?error=".urlencode("Erreur d'ajout veriifiez les valeurs !!"));
    exit();
}

require_once "Classes/GestionSalle.php";
require_once "Classes/Salle.php";

$gestionSalle = unserialize($_SESSION['gestionSalle']);
$salle = new Salle($nom, $capacite, $localisation, 'oui');

if ($gestionSalle->verifierSalle($nom)) {

    header("location: index.php?error=".urlencode("Salle existe deja"));
    exit();
}


$gestionSalle->ajouterSalle($salle);

$_SESSION['gestionSalle'] = serialize($gestionSalle);
header("location: index.php");
exit();
