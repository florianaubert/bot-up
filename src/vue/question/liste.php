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
    $clePrimaireURL = rawurlencode($question->getId());
    echo "<p>{$titreHTML} 
<a href='controleurFrontal.php?controleur=question&action=afficherDetail&login={$clePrimaireURL}'>{Voir Détails}</a>
<a href='controleurFrontal.php?controleur=question&action=supprimer&id={$clePrimaireURL}'>{Supprimer}</a>
<a href='controleurFrontal.php?controleur=question&action=afficherFormulaireMiseAJour&login={$clePrimaireURL}'>{Modifier}</a>
</p>";
}
?>
<a href="controleurFrontal.php?controleur=question&action=afficherFormulaireCreation"> Créer une Question </a>
</body>
</html>
