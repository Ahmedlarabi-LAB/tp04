<?php
session_start();


require_once "Classes/GestionSalle.php";
require_once "Classes/Salle.php";

if (!empty($_POST['nomSupp'])) {
    $nom = trim($_POST['nomSupp']);
}else {
    header('location: index.php');
    exit();
}
if (strlen($nom) > 25 || strlen($nom) < 1 ) {
    header("location: index.php?error=".urlencode("Valeurs incorrect (supprimer) !"));
    exit();
}


$gestion = unserialize($_SESSION['gestionSalle']);



if (!$gestion->verifierSalle($nom)) {

    header('location: index.php?error='.urlencode("Salle inexistante"));
    exit();
}

$gestion->supprimerSalle($nom);




$_SESSION['gestionSalle'] = serialize($gestion);
header("location: index.php");
exit();