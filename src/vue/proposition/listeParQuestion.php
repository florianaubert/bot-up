<?php
/** @var string $titre */

use App\Vote\Lib\ConnexionUtilisateur;
use App\Vote\Modele\DataObject\Proposition;
use App\Vote\Modele\Repository\UtilisateurRepository;

echo "<h1 class='title'>{$titre}</h1>";
$compteur = 1;

/** @var Proposition[] $propositions */
foreach ($propositions as $proposition) {
    $clePrimaireURL = rawurlencode($proposition->getId());

    echo "<div class='box'>";
    echo "<p class='subtitle'>Proposition $compteur</p>";
    echo "<div class='buttons'>";
    echo "<a class='button is-link is-light' href='controleurFrontal.php?controleur=proposition&action=afficherDetail&idQuestion={$clePrimaireURL}'>Voir Détails</a>";
    if((!ConnexionUtilisateur::estAdministrateur() && ConnexionUtilisateur::estAuteur($proposition->getId())) ||
        (ConnexionUtilisateur::estAdministrateur() && new UtilisateurRepository()->recupererParClePrimaire([ConnexionUtilisateur::getLoginUtilisateurConnecte()]) != null)) {
        echo "<a class='button is-danger is-light' href='controleurFrontal.php?controleur=proposition&action=supprimer&idQuestion={$clePrimaireURL}'>Supprimer</a>";
        echo "<a class='button is-link is-light' href='controleurFrontal.php?controleur=proposition&action=afficherFormulaireMiseAJour&idQuestion={$clePrimaireURL}'>Modifier</a>";
    }
    echo "<a class='button is-link is-light' href='controleurFrontal.php?controleur=vote&action=afficherFormulaireCreation&idQuestion={$clePrimaireURL}'>Voter</a>";
    echo "</div>";
    echo "</div>";
    $compteur++;
}

/** @var string $idQuestion */
$idQuestionURL = rawurlencode($idQuestion);
// Bouton pour créer une nouvelle proposition
echo "<a class='button is-primary mt-4' 
href='controleurFrontal.php?controleur=proposition&action=afficherFormulaireCreation&idQuestion=$idQuestionURL'>
Créer une Proposition</a>"

?>