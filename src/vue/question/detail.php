<?php
/** @var \App\Vote\Modele\DataObject\Question $question */
/** @var \App\Vote\Modele\DataObject\Section $sections */

use App\Vote\Modele\Repository\QuestionRepository;
use \App\Vote\Modele\Repository\VoteAustralienRepository;
use \App\Vote\Lib\ConnexionUtilisateur;

$titreHTML = htmlspecialchars($question->getTitre());
$commentaireQuestionHTML = htmlspecialchars($question->getCommentaire());
$idQuestion = $question->getId();
$clePrimaireURL = rawurlencode($idQuestion);
?>

<div class="box">
    <p class="title is-5"><?php echo $titreHTML; ?> ?</p><br>
    <?php
    foreach ($sections as $index => $section) {
        $titreHTML =  htmlspecialchars($section->getTitreSection());
        echo '<p class="subtitle is-6">Section '.($index+1).'</p>';
        echo "<p class='content'> {$titreHTML}</p>";
        $commentaireHTML =  htmlspecialchars($section->getCommentaireSection());
        echo '<p class="subtitle is-6">Commentaire '.($index+1).'</p>';
        echo "<p class='content'> {$commentaireHTML}</p>";
    }
    ?>

    <p class="subtitle is-6">Dates de la phase de Proposition :</p>
    <?php
    setlocale(LC_TIME, 'fr_FR.UTF-8');
    $datePropositionDebutHTML = htmlspecialchars($question->getDatePropositionDebut()->format("d-m-Y"));
    $datePropositionFinHTML = htmlspecialchars($question->getDatePropositionFin()->format('d-m-Y'));
    echo "<p class='content'> Début {$datePropositionDebutHTML} / Fin {$datePropositionFinHTML}</p>"
    ?>

    <p class="subtitle is-6">Dates de la phase de Vote :</p>
    <?php
    $dateVoteDebutHTML = htmlspecialchars($question->getDateVoteDebut()->format("d-m-Y"));
    $dateVoteFinHTML = htmlspecialchars($question->getDateVoteFin()->format('d-m-Y'));
    echo "<p class='content'> Début {$dateVoteDebutHTML} / Fin {$dateVoteFinHTML}</p>"
    ?>

    <?php
        if (!empty($question->getCommentaire())){
            echo '<p class="subtitle is-6">Commentaire :</p>';
            echo "<p class='content'> {$commentaireQuestionHTML} </p>";
        }
    ?>


</div>

<?php
echo "<div class='buttons'><a class='button is-primary mt-4' 
href='controleurFrontal.php?controleur=proposition&action=afficherListeParQuestion&idQuestion=$clePrimaireURL'>
Voir la liste des propositions</a>";
// Bouton pour créer une nouvelle proposition
if(ConnexionUtilisateur::estParticipant($idQuestion)) {
    echo "<a class='button is-primary mt-4' 
    href='controleurFrontal.php?controleur=proposition&action=afficherFormulaireCreation&idQuestion=$clePrimaireURL'>
    Créer une Proposition</a>";
}
if ((new QuestionRepository())->recupererParClePrimaire([$clePrimaireURL])->getTypeScrutin() == "vote_australien") {
    if(ConnexionUtilisateur::estConnecte()
        && !(new VoteAustralienRepository())->aVotePourQuestion($idQuestion, ConnexionUtilisateur::getLoginUtilisateurConnecte())
        && ConnexionUtilisateur::estParticipant($idQuestion)) {
        echo "<a class='button is-primary mt-4' 
        href='controleurFrontal.php?controleur=voteAustralien&action=afficherFormulaireCreation&idQuestion=$clePrimaireURL'>
        Voter</a>";
    }
    echo "<a class='button is-primary mt-4' 
    href='controleurFrontal.php?controleur=voteAustralien&action=afficherResultat&idQuestion=$clePrimaireURL'>
    Voir le résultat</a></div>";
} else {
    echo "<a class='button is-primary mt-4' 
    href='controleurFrontal.php?controleur=voteMajoritaire&action=afficherResultat&idQuestion=$clePrimaireURL'>
    Voir le résultat</a></div>";
}
?>
