
<?php
/** @var string $titre */

use App\Vote\Modele\DataObject\Proposition;

echo "<h1>" . $titre . "</h1>";
/** @var Proposition[] $propositions */
foreach ($propositions as $proposition) {
    $idHTML = htmlspecialchars($proposition->getId());
    $idURL = rawurlencode($proposition->getId());
    echo "<p>{$idHTML}";
echo "<a href='controleurFrontal.php?controleur=proposition&action=afficherDetail&id={$idURL}'>{Voir Détails}</a>";
echo "<a href='controleurFrontal.php?controleur=proposition&action=supprimer&id={$idURL}'>{Supprimer}</a>";
//echo "<a href='controleurFrontal.php?controleur=proposition&action=afficherFormulaireMiseAJour&id={$idURL}'>{Modifier}</a>";
echo "</p>";
}

//echo "<a href="controleurFrontal.php?controleur=proposition&action=afficherFormulaireCreation"> Créer une Proposition </a>";

?>