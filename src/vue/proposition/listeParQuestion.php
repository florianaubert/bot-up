<?php
/** @var string $sousTitre */
/** @var string $idQuestion */
/** @var Question $question */
/** @var Proposition[] $propositions */
/** @var Utilisateur $utilisateurConnecte */
/** @var boolean[] $peutVoterParProposition */
/** @var boolean[] $peutModifierVoteParProposition */


use App\Vote\Lib\ConnexionUtilisateur;
use App\Vote\Modele\DataObject\Proposition;
use App\Vote\Modele\DataObject\Question;
use App\Vote\Modele\DataObject\Utilisateur;

$sousTitreHTML = htmlspecialchars($sousTitre);
echo "<h1 class='title'>$sousTitreHTML</h1>";

$now = new DateTime();
$idQuestion = $question->getIdQuestion();

foreach ($propositions as $proposition) {
    $idProposition = $proposition->getIdProposition();
    $idPropositionURL = rawurlencode($idProposition);
    $titrePropositionHTML=htmlspecialchars($proposition->getTitreProposition());

    echo "<div class='box'>";
    echo "<p class='subtitle'>Proposition : $titrePropositionHTML</p>";
    echo "<div class='buttons'>";
    echo "<a class='button is-link is-light' href='controleurFrontal.php?controleur=proposition&action=afficherDetail&idProposition={$idPropositionURL}'>Voir Détails</a>";
    if((!ConnexionUtilisateur::estAdministrateur() && (ConnexionUtilisateur::estAuteur($idProposition) || ConnexionUtilisateur::estCoAuteur($idProposition))) ||
        (ConnexionUtilisateur::estAdministrateur() && $utilisateurConnecte != null)) {
        echo "<a class='button is-danger is-light' href='controleurFrontal.php?controleur=proposition&action=supprimer&idProposition={$idPropositionURL}'>Supprimer</a>";
        echo "<a class='button is-link is-light' href='controleurFrontal.php?controleur=proposition&action=afficherFormulaireMiseAJour&idProposition={$idPropositionURL}'>Modifier</a>";
        echo "<a class='button is-link is-light' href='controleurFrontal.php?controleur=utilisateur&action=afficherFormulaireInscriptionCoAuteur&idProposition={$idPropositionURL}'>Inscrire Co-Auteur</a>";
    }
    if (ConnexionUtilisateur::estConnecte() && $question->getDateVoteDebut() <= $now && $question->getDateVoteFin() >= $now) {
        if($peutVoterParProposition[$idProposition]) {
            echo "<a class='button is-link is-light' href='controleurFrontal.php?controleur=voteMajoritaire&action=afficherFormulaireCreation&idProposition={$idPropositionURL}'>Voter</a>";
        } else if ($peutModifierVoteParProposition[$idProposition]) {
            echo "<a class='button is-link is-light' href='controleurFrontal.php?controleur=voteMajoritaire&action=afficherFormulaireMiseAJour&idProposition={$idPropositionURL}'>Modifier Vote</a>";
        }
    }
    echo "</div>";
    echo "</div>";
}

$idQuestionURL = rawurlencode($idQuestion);
$now = new DateTime();
// Bouton pour créer une nouvelle proposition
if(ConnexionUtilisateur::estParticipant($idQuestion) && $question->getDatePropositionDebut() <= $now && $question->getDatePropositionFin() >= $now) {
    echo "<a class='button is-primary mt-4' 
    href='controleurFrontal.php?controleur=proposition&action=afficherFormulaireCreation&idQuestion=$idQuestionURL'>
    Créer une Proposition</a>";
}

?>