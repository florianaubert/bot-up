<?php
/** @var \App\Vote\Modele\DataObject\Question $question */
$titreHTML = htmlspecialchars($question->getTitre());
$planHTML = htmlspecialchars($question->getPlan());
?>

<div class="box">
    <p class="title is-5"><?php echo $titreHTML; ?> ?</p><br>
    <p class="subtitle is-6">Dont voici le plan :</p>
    <p class="content"><?php echo $planHTML; ?></p>
</div>

<?php
//require "liste.php";
?>
