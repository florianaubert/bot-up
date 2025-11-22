<?php
/** @var string $titre */
use App\Vote\Modele\DataObject\Proposition;
use \App\Vote\Lib\ConnexionUtilisateur;
use App\Vote\Modele\Repository\UtilisateurRepository;

echo "<h1 class='title'>{$titre}</h1>";

/** @var Proposition[] $propositions */
foreach ($propositions as $p) {
    $clePrimaireURL = rawurlencode($p->getIdProposition());
    $clePrimaireHTML = htmlspecialchars($p->getIdProposition());

    echo "<div class='box'>";
    echo "<p class='subtitle'>$clePrimaireHTML</p>";
    echo "<div class='buttons'>";
    echo "<a class='button is-link is-light' href='controleurFrontal.php?controleur=proposition&action=afficherDetail&idProposition={$clePrimaireURL}'>Voir Détails</a>";
    echo "<a class='button is-danger is-light' href='controleurFrontal.php?controleur=proposition&action=supprimer&idProposition={$clePrimaireURL}'>Supprimer</a>";
    echo "<a class='button is-link is-light' href='controleurFrontal.php?controleur=proposition&action=afficherFormulaireMiseAJour&idProposition={$clePrimaireURL}'>Modifier</a>";
    echo "<a class='button is-link is-light' href='controleurFrontal.php?controleur=voteMajoritaire&action=afficherFormulaireCreation&idProposition={$clePrimaireURL}'>Voter</a>";
    echo "</div>";
    echo "</div>";
}

?>