<!DOCTYPE html>
<html lang="fr">

<?php

include_once "header.php";
?>

<body>

<?php
require_once "Classes/GestionSalle.php";
require_once "Classes/Salle.php";
if (!isset($_SESSION['gestionSalle'])) {
    $gestionSalle = new GestionSalle();
    $obj = json_decode(file_get_contents("Data/json-data-salle.json"), true);
    foreach ($obj as $json) {
        $salle = new Salle($json["nom"], $json["capacité"], $json["localisation"], $json["disponible"]);

        $gestionSalle->ajouterSalle($salle);
    }

    $gestionSalle->afficherToutesSalles();
    $_SESSION['gestionSalle'] = serialize($gestionSalle);
} else {
    $gestionSalle = unserialize($_SESSION['gestionSalle']);
    $gestionSalle->afficherToutesSalles();
}

if (isset($_GET['error'])) {
    echo "<div class='bloc'>";
    echo "<h1>Erreur</h1>";
    echo "<p>". $_GET['error'] ."</p>";
    echo "<a href='index.php'>Okay</a>";
    echo "</div>";
}

?>



<div class="bloc">
    <fieldset>
        <legend>Ajouter une salle</legend>
    <form action="ajouter_salle.php" method="post">
        <label for="nomAjout">Nom</label>
        <input id="nomAjout" type="text" name="nomAjout" minlength="0" maxlength="25" required>
        <label for="capacite">Capacité</label>
        <input id="capacite" type="number" name="capacite" min=0 max="150" required>
        <label for="localisation">Localisation</label>
        <input id="localisation" type="text" name="localisation" maxlength="10" minlength="0" required>
        <br><br>
        <input type="submit" value="Ajouter" formmethod="post">
    </form>
    </fieldset>
</div>


<div class="bloc">
    <fieldset>
        <legend>Supprimer une salle</legend>

    <form action="supprimer_salle.php" method="post">
        <label for="nomSupp">Nom</label>
        <input id="nomSupp" type="text" name="nomSupp"  minlength="0" maxlength="25" required>
        <br><br>
        <input type="submit" value="Supprimer" formmethod="post">
    </form>
    </fieldset>
</div>

<div class="bloc">
    <fieldset>
        <legend>Modifier une salle</legend>


    <form action="modifier_salle.php" method="post">
        <label for="nom">Nom</label>
        <input id="nom" type="text" name="nom" minlength="0" maxlength="25" required>
        <br><br>
        <input type="submit" value="Changer" formmethod="post">
    </form>
        </fieldset>
</div>
</body>
</html>
