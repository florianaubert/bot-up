<?php
/** @var string $titre */
use App\Vote\Modele\DataObject\Proposition;
use \App\Vote\Lib\ConnexionUtilisateur;
use App\Vote\Modele\Repository\UtilisateurRepository;

$titreHTML = htmlspecialchars($titre);
echo "<h1 class='title'>$titreHTML</h1>";

/** @var Proposition[] $propositions */
foreach ($propositions as $p) {
    $idPropositionURL = rawurlencode($p->getIdProposition());
    $idPropositionHTML = htmlspecialchars($p->getIdProposition());

    echo "<div class='box'>";
    echo "<p class='subtitle'>$idPropositionHTML</p>";
    echo "<div class='buttons'>";
    echo "<a class='button is-link is-light' href='controleurFrontal.php?controleur=proposition&action=afficherDetail&idProposition={$idPropositionURL}'>Voir Détails</a>";
    echo "<a class='button is-danger is-light' href='controleurFrontal.php?controleur=proposition&action=supprimer&idProposition={$idPropositionURL}'>Supprimer</a>";
    echo "<a class='button is-link is-light' href='controleurFrontal.php?controleur=proposition&action=afficherFormulaireMiseAJour&idProposition={$idPropositionURL}'>Modifier</a>";
    echo "<a class='button is-link is-light' href='controleurFrontal.php?controleur=voteMajoritaire&action=afficherFormulaireCreation&idProposition={$idPropositionURL}'>Voter</a>";
    echo "</div>";
    echo "</div>";
}

?>