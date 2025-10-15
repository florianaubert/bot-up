<?php
/** @var \App\Vote\Modele\DataObject\Question $question */
$titreHTML = htmlspecialchars($question->getTitre());
$planHTML = htmlspecialchars($question->getPlan());
$commentaireHTML = htmlspecialchars($question->getCommentaire());
$clePrimaireURL = rawurlencode($question->getId());
?>

<div class="box">
    <p class="title is-5"><?php echo $titreHTML; ?> ?</p><br>
    <p class="subtitle is-6">Voici le plan :</p>
    <p class="content"><?php echo $planHTML; ?></p>
    <?php
        if (!empty($question->getCommentaire())){
            echo '<p class="subtitle is-6">Commentaire :</p>';
            echo "<p class='content'> {$commentaireHTML} </p>";
        }
    ?>


</div>

<?php
echo "<div class='buttons'><a class='button is-primary mt-4' 
href='controleurFrontal.php?controleur=proposition&action=afficherListeParQuestion&idQuestion=$clePrimaireURL'>
Voir la liste des propositions</a>";
// Bouton pour créer une nouvelle proposition
echo "<a class='button is-primary mt-4' 
href='controleurFrontal.php?controleur=proposition&action=afficherFormulaireCreation&idQuestion=$clePrimaireURL'>
Créer une Proposition</a></div>";
?>
