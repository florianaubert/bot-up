<?php

use App\Vote\Modele\DataObject\Question;
use App\Vote\Modele\DataObject\Section;
use App\Vote\Modele\Repository\QuestionRepository;
use \App\Vote\Modele\Repository\VoteAustralienRepository;
use \App\Vote\Lib\ConnexionUtilisateur;

/** @var Question $question */
/** @var Section[] $sections */
/** @var boolean $estParticipant */
/** @var boolean $estVoteAustralien */
/** @var boolean $aVoteAustralien */

$titreHTML = htmlspecialchars($question->getTitre());
$commentaireQuestionHTML = htmlspecialchars($question->getCommentaire());
$idQuestion = $question->getIdQuestion();
$idQuestionURL = rawurlencode($idQuestion);
?>

<p class="title is-4"><?= $titreHTML ?> ?</p>
    <?php
    foreach ($sections as $index => $section) {
        echo "<div class='box'>";
        $titreHTML =  htmlspecialchars($section->getTitreSection());
        echo '<p class="subtitle is-5 has-text-weight-bold">Section '.($index+1).'</p>';
        echo "<p class='content'> {$titreHTML}</p>";
        $commentaireHTML =  htmlspecialchars($section->getCommentaireSection());
        if ($commentaireHTML) {
            echo '<p class="subtitle is-5 has-text-weight-bold">Commentaire '.($index+1).'</p>';
            echo "<p class='content'> {$commentaireHTML}</p>";
        }
        echo "</div>";
    }
    ?>

    <div class='box'>
        <p class="subtitle is-5 has-text-weight-bold">Dates de la phase de Proposition :</p>
        <?php
        setlocale(LC_TIME, 'fr_FR.UTF-8');
        $datePropositionDebutHTML = htmlspecialchars($question->getDatePropositionDebut()->format("d-m-Y"));
        $datePropositionFinHTML = htmlspecialchars($question->getDatePropositionFin()->format('d-m-Y'));
        echo "<p class='content'> Début {$datePropositionDebutHTML} / Fin {$datePropositionFinHTML}</p>"
        ?>
    </div>

    <div class='box'>
        <p class="subtitle is-5 has-text-weight-bold">Dates de la phase de Vote :</p>
        <?php
        $dateVoteDebutHTML = htmlspecialchars($question->getDateVoteDebut()->format("d-m-Y"));
        $dateVoteFinHTML = htmlspecialchars($question->getDateVoteFin()->format('d-m-Y'));
        echo "<p class='content'> Début {$dateVoteDebutHTML} / Fin {$dateVoteFinHTML}</p>"
        ?>
    </div>

    <!-- pour afficher ou non le commentaire de la question en fonction de si il est présent -->
    <?php
        if (!empty($commentaireQuestionHTML)){
            echo "<div class='box'><p class='subtitle is-5 has-text-weight-bold'>Commentaire :</p>";
            echo "<p class='content'> {$commentaireQuestionHTML} </p></div>";
        }
    ?>

<?php
echo "<div class='buttons'><a class='button is-primary mt-4' 
href='controleurFrontal.php?controleur=proposition&action=afficherListeParQuestion&idQuestion=$idQuestionURL'>
Voir la liste des propositions</a>";
$now = new DateTime();
// Bouton pour créer une nouvelle proposition
if($estParticipant && $question->getDatePropositionDebut() <= $now && $question->getDatePropositionFin() >= $now) {
    echo "<a class='button is-primary mt-4' 
    href='controleurFrontal.php?controleur=proposition&action=afficherFormulaireCreation&idQuestion=$idQuestionURL'>
    Créer une Proposition</a>";
}
if ($estVoteAustralien) {
    if ($estParticipant && $question->getDateVoteDebut() <= $now && $question->getDateVoteFin() >= $now) {
        if (!$aVoteAustralien) {
            echo "<a class='button is-primary mt-4' 
            href='controleurFrontal.php?controleur=voteAustralien&action=afficherFormulaireCreation&idQuestion=$idQuestionURL'>
            Voter</a>";
        } else {
            echo "<a class='button is-primary mt-4' 
            href='controleurFrontal.php?controleur=voteAustralien&action=afficherFormulaireMiseAJour&idQuestion=$idQuestionURL'>
            Modifier vote</a>";
        }
    }
    if ($question->getDateVoteFin() <= $now) {
        echo "<a class='button is-primary mt-4' 
        href='controleurFrontal.php?controleur=voteAustralien&action=afficherResultat&idQuestion=$idQuestionURL'>
        Voir le résultat</a></div>";
    }
} else {
    if ($question->getDateVoteFin() <= $now) {
        echo "<a class='button is-primary mt-4' 
        href='controleurFrontal.php?controleur=voteMajoritaire&action=afficherResultat&idQuestion=$idQuestionURL'>
        Voir le résultat</a></div>";
    }
}
?>
