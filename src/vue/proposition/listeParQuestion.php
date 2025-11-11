<?php
/** @var string $titre */
use App\Vote\Modele\DataObject\Proposition;

echo "<h1 class='title'>{$titre}</h1>";

/** @var Proposition[] $propositions */
foreach ($propositions as $proposition) {
    $clePrimaireURL = rawurlencode($proposition->getId());
    $clePrimaireHTML = htmlspecialchars($proposition->getId());

    echo "<div class='box'>";
    echo "<p class='subtitle'>$clePrimaireHTML</p>";
    echo "<div class='buttons'>";
    echo "<a class='button is-link is-light' href='controleurFrontal.php?controleur=proposition&action=afficherDetail&id={$clePrimaireURL}'>Voir Détails</a>";
    echo "<a class='button is-danger is-light' href='controleurFrontal.php?controleur=proposition&action=supprimer&id={$clePrimaireURL}'>Supprimer</a>";
    echo "<a class='button is-link is-light' href='controleurFrontal.php?controleur=proposition&action=afficherFormulaireMiseAJour&id={$clePrimaireURL}'>Modifier</a>";
    echo "<a class='button is-link is-light' href='controleurFrontal.php?controleur=voteMajoritaire&action=afficherFormulaireCreation&id={$clePrimaireURL}'>Voter</a>";
    echo "</div>";
    echo "</div>";
}

/** @var string $idQuestion */
$idQuestionURL = rawurlencode($idQuestion);
// Bouton pour créer une nouvelle proposition
echo "<a class='button is-primary mt-4' 
href='controleurFrontal.php?controleur=proposition&action=afficherFormulaireCreation&idQuestion=$idQuestionURL'>
Créer une Proposition</a>"

?>