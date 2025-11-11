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
<<<<<<< src/vue/proposition/listeParQuestion.php
    echo "<a class='button is-link is-light' href='controleurFrontal.php?controleur=proposition&action=afficherDetail&id={$clePrimaireURL}'>Voir Détails</a>";
    echo "<a class='button is-danger is-light' href='controleurFrontal.php?controleur=proposition&action=supprimer&id={$clePrimaireURL}'>Supprimer</a>";
    echo "<a class='button is-link is-light' href='controleurFrontal.php?controleur=proposition&action=afficherFormulaireMiseAJour&id={$clePrimaireURL}'>Modifier</a>";
    echo "<a class='button is-link is-light' href='controleurFrontal.php?controleur=voteMajoritaire&action=afficherFormulaireCreation&id={$clePrimaireURL}'>Voter</a>";
=======
    echo "<a class='button is-link is-light' href='controleurFrontal.php?controleur=proposition&action=afficherDetail&idProposition={$clePrimaireURL}'>Voir Détails</a>";
    if((!ConnexionUtilisateur::estAdministrateur() && (ConnexionUtilisateur::estAuteur($proposition->getId()) || ConnexionUtilisateur::estCoAuteur($proposition->getId()))) ||
        (ConnexionUtilisateur::estAdministrateur() && new UtilisateurRepository()->recupererParClePrimaire([ConnexionUtilisateur::getLoginUtilisateurConnecte()]) != null)) {
        echo "<a class='button is-danger is-light' href='controleurFrontal.php?controleur=proposition&action=supprimer&idProposition={$clePrimaireURL}'>Supprimer</a>";
        echo "<a class='button is-link is-light' href='controleurFrontal.php?controleur=proposition&action=afficherFormulaireMiseAJour&idProposition={$clePrimaireURL}'>Modifier</a>";
        echo "<a class='button is-link is-light' href='controleurFrontal.php?controleur=utilisateur&action=afficherFormulaireInscriptionCoAuteur&idProposition={$clePrimaireURL}'>Inscrire Co-Auteur</a>";
    }
    echo "<a class='button is-link is-light' href='controleurFrontal.php?controleur=voteMajoritaire&action=afficherFormulaireCreation&id={$clePrimaireURL}'>Voter</a>";
>>>>>>> src/vue/proposition/listeParQuestion.php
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