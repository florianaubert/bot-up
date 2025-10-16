<?php
/** @var \App\Vote\Modele\DataObject\Proposition $proposition */
$idQuestionHTML = htmlspecialchars($proposition->getIdQuestion());
$descriptionHTML = htmlspecialchars($proposition->getDescription());
?>

<div class="box">
    <p class="title is-5">Proposition pour la question <?php echo $idQuestionHTML; ?></p><br>
    <p class="subtitle is-6">Voici la description :</p>
    <p class="content"><?php echo "$descriptionHTML" ?></p>
</div>