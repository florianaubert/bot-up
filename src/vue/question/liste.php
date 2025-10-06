<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Liste des utilisateurs</title>
</head>
<body>
<?php
/** @var string $titre */

use App\Vote\Modele\DataObject\Question;

echo "<h1>" . $titre . "</h1>";
/** @var Question[] $questions */
foreach ($questions as $question) {
    //$loginHTML = htmlspecialchars($utilisateur->getLogin());
    $titreHTML = htmlspecialchars($question->getTitre());
    $loingURL = rawurlencode($question->getId());
    echo "<p>{$titreHTML} 
<a href='controleurFrontal.php?controleur=question&action=afficherDetail&login={$loingURL}'>{Voir Détails}</a>
<a href='controleurFrontal.php?controleur=question&action=supprimer&login={$loingURL}'>{Supprimer}</a>
<a href='controleurFrontal.php?controleur=question&action=afficherFormulaireMiseAJour&login={$loingURL}'>{Modifier}</a>
</p>";
}
?>
<a href="controleurFrontal.php?controleur=question&action=afficherFormulaireCreation"> Créer un utilisateur </a>
</body>
</html>
