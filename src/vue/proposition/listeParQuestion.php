<?php
/** @var string $sousTitre */
/** @var string $idQuestion */
/** @var Proposition[] $propositions */

use App\Vote\Lib\ConnexionUtilisateur;
use App\Vote\Modele\DataObject\Proposition;
use App\Vote\Modele\Repository\UtilisateurRepository;
use \App\Vote\Modele\Repository\VoteMajoritaireRepository;
use \App\Vote\Modele\Repository\QuestionRepository;

echo "<h1 class='title'>{$sousTitre}</h1>";
$compteur = 1;

foreach ($propositions as $proposition) {
    $idProposition = $proposition->getIdProposition();
    $idPropositionURL = rawurlencode($idProposition);

    echo "<div class='box'>";
    echo "<p class='subtitle'>Proposition $compteur</p>";
    echo "<div class='buttons'>";
    echo "<a class='button is-link is-light' href='controleurFrontal.php?controleur=proposition&action=afficherDetail&idProposition={$idPropositionURL}'>Voir Détails</a>";
    if((!ConnexionUtilisateur::estAdministrateur() && (ConnexionUtilisateur::estAuteur($idProposition) || ConnexionUtilisateur::estCoAuteur($idProposition))) ||
        (ConnexionUtilisateur::estAdministrateur() && (new UtilisateurRepository())->recupererParClePrimaire([ConnexionUtilisateur::getLoginUtilisateurConnecte()]) != null)) {
        echo "<a class='button is-danger is-light' href='controleurFrontal.php?controleur=proposition&action=supprimer&idProposition={$idPropositionURL}'>Supprimer</a>";
        echo "<a class='button is-link is-light' href='controleurFrontal.php?controleur=proposition&action=afficherFormulaireMiseAJour&idProposition={$idPropositionURL}'>Modifier</a>";
        echo "<a class='button is-link is-light' href='controleurFrontal.php?controleur=utilisateur&action=afficherFormulaireInscriptionCoAuteur&idProposition={$idPropositionURL}'>Inscrire Co-Auteur</a>";
    }
    if(ConnexionUtilisateur::estConnecte()
        && ConnexionUtilisateur::estParticipant($idQuestion)
        && !(new VoteMajoritaireRepository())->aVote($idProposition, ConnexionUtilisateur::getLoginUtilisateurConnecte())
        && (new QuestionRepository())->recupererParClePrimaire([$idQuestion])->getTypeScrutin() == 'jugement_majoritaire') {
        echo "<a class='button is-link is-light' href='controleurFrontal.php?controleur=voteMajoritaire&action=afficherFormulaireCreation&idProposition={$idPropositionURL}'>Voter</a>";
    }
    echo "</div>";
    echo "</div>";
    $compteur++;
}

$idQuestionURL = rawurlencode($idQuestion);
// Bouton pour créer une nouvelle proposition
if(ConnexionUtilisateur::estParticipant($idQuestion)) {
    echo "<a class='button is-primary mt-4' 
    href='controleurFrontal.php?controleur=proposition&action=afficherFormulaireCreation&idQuestion=$idQuestionURL'>
    Créer une Proposition</a>";
}

?>